import subprocess
import sys
from pathlib import Path

echecs = 0
for t in sorted(Path(__file__).parent.glob("test_*.py")):
    if subprocess.run([sys.executable, str(t)]).returncode:
        print(f"ÉCHEC {t}")
        echecs += 1
print(f"{echecs} échec(s)")
sys.exit(1 if echecs else 0)
