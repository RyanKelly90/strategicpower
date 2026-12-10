"""Deploy tracked theme files via explicit FTPS using the saved server pin."""

import ftplib
import hashlib
import os
import ssl
import subprocess
import sys
from pathlib import Path, PurePosixPath
from urllib.request import urlopen
from uuid import uuid4


THEME = Path("wp-content/themes/rane-starter")
DESTINATION = PurePosixPath("/public_html") / THEME
SITE = "https://strategicpower.ranelabs.com/"


class StagingFTP(ftplib.FTP_TLS):
    def verify_peer(self, socket):
        fingerprint = hashlib.sha256(socket.getpeercert(binary_form=True)).hexdigest()
        if fingerprint != os.environ["FTP_CERT_SHA256"].lower():
            socket.close()
            raise ssl.SSLCertVerificationError("Staging FTP certificate pin mismatch")

    def auth(self):
        response = super().auth()
        self.verify_peer(self.sock)
        return response

    def ntransfercmd(self, command, rest=None):
        socket, size = super().ntransfercmd(command, rest)
        self.verify_peer(socket)
        return socket, size


def remote_digest(ftp, path):
    digest = hashlib.sha256()
    ftp.retrbinary(f"RETR {path}", digest.update)
    return digest.digest()


def public_response(url):
    with urlopen(url, timeout=20) as response:
        if response.status != 200 or not response.url.startswith(SITE):
            raise ValueError("Unexpected staging HTTP response")
        return response.read()


def deploy(ftp, paths):
    # Check directory types before following paths, including existing assets.
    listings = {PurePosixPath("."): dict(ftp.mlsd())}
    missing = []

    def listing(directory):
        if directory not in listings:
            kind = listing(directory.parent).get(directory.name, {}).get("type")
            if kind is None:
                missing.append(directory)
                listings[directory] = {}
            elif kind == "dir":
                listings[directory] = dict(ftp.mlsd(str(directory)))
            else:
                raise ValueError("Expected a remote directory")
        return listings[directory]

    updates = []
    for path in paths:
        relative = PurePosixPath(path.relative_to(THEME))
        kind = listing(relative.parent).get(relative.name, {}).get("type")
        if kind not in (None, "file"):
            raise ValueError("Expected a regular remote file")
        digest = hashlib.sha256(path.read_bytes()).digest()
        if kind is None or remote_digest(ftp, relative) != digest:
            updates.append((path, relative, digest))

    for directory in missing:
        ftp.mkd(str(directory))
    for path, relative, digest in updates:
        temporary = relative.with_name(f".{uuid4().hex}.tmp")
        try:
            with path.open("rb") as source:
                ftp.storbinary(f"STOR {temporary}", source)
            if remote_digest(ftp, temporary) != digest:
                raise ValueError("Staged upload checksum mismatch")
            ftp.rename(str(temporary), str(relative))
        except Exception:
            try:
                ftp.delete(str(temporary))
            except ftplib.all_errors:
                pass
            raise
    print(f"Verified {len(paths)} theme files. Uploaded {len(updates)} changed files.", flush=True)


def main():
    base_dir = PurePosixPath(os.environ["FTP_BASE_DIR"])
    if base_dir not in (DESTINATION, DESTINATION.parents[2]):
        raise ValueError("Configured staging directory does not match the verified path")

    tracked = subprocess.check_output(["git", "ls-files", "-z", "--", str(THEME)])
    paths = [Path(os.fsdecode(name)) for name in tracked.split(b"\0") if name]
    if not paths or any(not path.is_file() or path.is_symlink() or "\r" in str(path) or "\n" in str(path) for path in paths):
        raise ValueError("Invalid local theme inventory")

    context = ssl.SSLContext(ssl.PROTOCOL_TLS_CLIENT)
    # Authenticate the self-signed server by pin before sending FTP credentials.
    context.check_hostname = False
    context.verify_mode = ssl.CERT_NONE
    with StagingFTP(context=context, timeout=30) as ftp:
        ftp.connect(os.environ["FTP_SERVER"], int(os.environ["FTP_PORT"]))
        ftp.auth()
        ftp.login(os.environ["FTP_USERNAME"], os.environ["FTP_PASSWORD"])
        ftp.prot_p()
        ftp.cwd(str(DESTINATION))
        if PurePosixPath(ftp.pwd()) != DESTINATION:
            raise ValueError("Unexpected staging FTP working directory")
        if b"/wp-content/themes/rane-starter/" not in public_response(SITE):
            raise ValueError("Staging homepage does not serve rane-starter")
        public_css = SITE + THEME.as_posix() + "/style.css"
        if remote_digest(ftp, "style.css") != hashlib.sha256(public_response(public_css)).digest():
            raise ValueError("Remote theme stylesheet differs from the public staging stylesheet")
        print(f"Verified destination {DESTINATION} against {SITE}", flush=True)
        deploy(ftp, paths)
        if hashlib.sha256(public_response(public_css + "?" + uuid4().hex)).digest() != remote_digest(ftp, "style.css"):
            raise ValueError("Deployed stylesheet does not match the public staging site")
        public_response(SITE)


if __name__ == "__main__":
    try:
        main()
    except (OSError, ValueError, KeyError, ftplib.Error, subprocess.CalledProcessError) as error:
        # Avoid logging unsanitized server replies or individual secret fields.
        code = str(error)[:3] if isinstance(error, ftplib.Error) else ""
        detail = str(error) if type(error) is ValueError else type(error).__name__
        print(f"Deployment failed: {detail} {code}".rstrip(), file=sys.stderr)
        sys.exit(1)
