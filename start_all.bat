@echo off
rem Menjalankan 3 layanan AI (RF 8001, CNN 8002, Fuzzy 8003), masing-masing di jendela sendiri.
set ROOT=%~dp0
start "RF 8001" cmd /k "cd /d %ROOT%ai-services\random-forest-regression && call venv\Scripts\activate.bat && uvicorn main:app --port 8001"
start "CNN 8002" cmd /k "cd /d %ROOT%ai-services\cnn && call venv\Scripts\activate.bat && uvicorn main:app --port 8002"
start "Fuzzy 8003" cmd /k "cd /d %ROOT%ai-services\fuzzy-mamdani && call venv\Scripts\activate.bat && uvicorn main:app --port 8003"
echo Tiga jendela layanan dibuka. Tunggu sampai ketiganya menulis "Application startup complete".
echo Lalu jalankan run_pipeline.bat untuk mencoba.
pause
