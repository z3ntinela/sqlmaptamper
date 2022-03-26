#!/Library/Frameworks/Python.framework/Versions/3.6/bin/python3
"""
Quipux EPN tamper sqlmap
"""
import subprocess
import urllib.parse
from lib.core.data import kb
from lib.core.enums import PRIORITY

__priority__ = PRIORITY.NORMAL

def dependencies():
    pass

def tamper(payload, **kwargs):
    """
    Encodes payloads using quipux EPN self encoding
    """
    retVal = payload

    try:
        if payload:
            result = subprocess.run(
                ['/usr/local/bin/php', '/Volumes/Documentos/Pentest/sqlmap/tamper/cipher.php', retVal],  # program and arguments
                stdout=subprocess.PIPE,  # capture stdout
                check=True  # raise exception if program fails
            )
            retVal = urllib.parse.quote_plus(result.stdout.decode())
    except subprocess.CalledProcessError as e:
        raise RuntimeError("command '{}' return with error (code {}): {}".format(e.cmd, e.returncode, e.output))
    return retVal


