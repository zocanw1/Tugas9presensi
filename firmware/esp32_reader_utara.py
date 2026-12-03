from machine import Pin, SPI
from time import sleep, sleep_ms
from network import WLAN, STA_IF
import json
import urequests
from mfrc522 import MFRC522

# ==========================================================
# SCRIPT INI HANYA MEMBACA KARTU.
# Tidak mengirim jenis datang/pulang. Web yang menentukan
# lewat sakelar mode di dashboard admin.
# Versi GERBANG UTARA.
# ==========================================================

# ================= KONFIGURASI =================
SSID = "jumanji"
PASSWORD = "11111111"

# Pin RC522 -> ESP32
PIN_SCK = 18
PIN_MOSI = 23
PIN_MISO = 19
PIN_SS = 5       # label SDA/SS di modul RC522
PIN_RST = 22

# IP laptop yang menjalankan Laragon (tanpa port, Apache di port 80).
# Ganti SERVER_HOST kalau IP laptop berubah (cek ipconfig).
SERVER_HOST = "192.168.137.1"
SERVER_PATH = "/polosan/api/tap"

# Kandidat IP laptop lain, dicoba otomatis kalau IP utama gagal.
SERVER_HOST_CANDIDATES = [SERVER_HOST, "192.168.137.1", "192.168.1.6"]

# Kode atau nama gerbang sesuai tabel "gerbang" pada proyek.
# Bisa "SEL", "UTR", atau nama seperti "Selatan"/"Gerbang Utara".
GATE_KODE = "UTR"

# Nama perangkat, hanya untuk log di sisi ESP32.
DEVICE = "esp32-rfid-reader-utara"

# Jeda minimal antar tap kartu yang sama (detik).
COOLDOWN_DETIK = 3
# ===============================================

wifi = WLAN(STA_IF)

if not wifi.active():
    wifi.active(True)
    sleep(1)

try:
    wifi.disconnect()
except OSError:
    pass

sleep(1)

print("Menghubungkan ke WiFi:", SSID)
wifi.connect(SSID, PASSWORD)

terhubung = False
for i in range(20):
    if wifi.isconnected():
        terhubung = True
        print("WiFi terhubung:", wifi.ifconfig())
        break
    print("Menunggu WiFi...", i + 1)
    sleep(1)

if not terhubung:
    print("Gagal konek WiFi")

# Inisialisasi RC522
spi = SPI(
    1,
    baudrate=1_000_000,
    polarity=0,
    phase=0,
    sck=Pin(PIN_SCK),
    mosi=Pin(PIN_MOSI),
    miso=Pin(PIN_MISO),
)

rfid = MFRC522(spi, Pin(PIN_SS, Pin.OUT), Pin(PIN_RST, Pin.OUT))


def format_uid(uid):
    # read_uid() bisa mengembalikan list int atau string heksadesimal.
    # Nilai inilah yang harus diisi pada kolom "RFID UID" di menu Data Siswa.
    if isinstance(uid, str):
        return uid.upper()

    return "".join("%02X" % int(b) for b in uid)


def kirim_uid(uid):
    # Hanya UID dan gerbang. Jenis datang/pulang ditentukan web.
    data = {
        "rfid_uid": uid,
        "gerbang_kode": GATE_KODE,
    }

    payload = json.dumps(data)

    for host in SERVER_HOST_CANDIDATES:
        url = "http://" + host + SERVER_PATH
        print("Mengirim ke", url, data)
        response = None
        try:
            response = urequests.post(
                url,
                data=payload,
                headers={"Content-Type": "application/json"},
            )
            if 200 <= response.status_code < 300:
                print("HTTP", response.status_code, ":", response.text)
            else:
                print("Server menolak data (HTTP", response.status_code, "):", response.text)
            return
        except Exception as e:
            print("Gagal ke", url, ":", e)
        finally:
            if response is not None:
                response.close()

    print("Semua IP laptop gagal dihubungi.")


versi = rfid.version()
print("RC522 versi: 0x%02X" % versi)
if versi == 0x00 or versi == 0xFF:
    print("RC522 tidak terdeteksi! Cek wiring dan VCC harus 3.3V.")

print("Tempelkan kartu...")

uid_terakhir = ""

while True:
    try:
        if not wifi.isconnected():
            print("WiFi putus, nyambung ulang...")
            wifi.connect(SSID, PASSWORD)
            sleep(5)
            continue

        uid = rfid.read_uid()

        if uid is None:
            uid_terakhir = ""
            sleep_ms(100)
            continue

        if not isinstance(uid, list):
            print("UID mentah:", uid)

        uid_teks = format_uid(uid)

        if uid_teks == uid_terakhir:
            sleep_ms(200)
            continue

        uid_terakhir = uid_teks
        print("Kartu terdeteksi:", uid_teks)

        kirim_uid(uid_teks)

        # Tahan kartu di reader tidak akan mengirim ulang selama cooldown.
        sleep(COOLDOWN_DETIK)
        uid_terakhir = ""

    except Exception as e:
        print("Gagal kirim:", e)

    sleep(1)