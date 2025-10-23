DIAGRO: Sistem Informasi Agrikultur. Merupakan sistem yg berisi seputar agrikultur dimulai dan juga terdapat sumber pengetahuan untuk belajar agrikultur lebih jauh dengan buku, jurnal, artikel, dsb.
Sistem ini dibuat menggunakan Bootstrap dan Laravel.

Di bagian backend, digunakan Laravel untuk logika utama melalui Controller dan routing sebagai direktori utama. Framework Bootstrap membuat tampilan website lebih menarik.

Sistem ini terdapat pengelolaan array data dan simulasi otentikasi.  Setelah login (dengan kata sandi minimal delapan karakter), controller akan memulai sesi. Secara umum, pengguna harus login sebelum menggunakan Middleware. Untuk data buku atau rekomendasi pengetahuan, controller menggunakan Data Array Statis, dan tampilan data berulang menggunakan @foreach serta menampilkan hasilnya menggunakan Bootstrap.
