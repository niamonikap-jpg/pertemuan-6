# Pertemuan 6 - Kapan Memilih Abstract Class vs Interface

- **Gunakan `abstract class`** ketika beberapa class memiliki **hubungan turunan (`is-a`)** yang erat, berbagi **state/properti** yang sama, atau memiliki **implementasi method bersama** selain method abstrak yang wajib dioverride anak-anaknya (contoh: `BangunDatar` sebagai induk bentuk geometri dengan properti/method bersama).
- **Gunakan `interface`** untuk mendefinisikan **kontrak perilaku (`can-do`)** yang dapat diterapkan oleh berbagai class yang tidak saling berkaitan secara hierarki, serta ketika sebuah class perlu mengimplementasikan **lebih dari satu kontrak** (contoh: `Notifikasi` dengan method `kirim()` yang diimplementasikan oleh `EmailNotifikasi`, `WhatsAppNotifikasi`, dan `SmsNotifikasi`).
  
