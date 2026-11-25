@echo off
rem Menjalankan run_pipeline.py memakai venv Fuzzy (sudah punya library httpx).
set ROOT=%~dp0
if not exist "%ROOT%ai-services\fuzzy-mamdani\venv\Scripts\python.exe" (
  echo venv Fuzzy belum dibuat. Lihat CARA_MENJALANKAN.md bagian Setup.
  pause
  exit /b 1
)
"%ROOT%ai-services\fuzzy-mamdani\venv\Scripts\python.exe" "%ROOT%run_pipeline.py" %*
pause
