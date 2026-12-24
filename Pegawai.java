Di Java, setiap kelas dipisah ke dalam filenya masing-masing. Kelas induk abstract class Pegawai menyimpan atribut protected final (nip, nama, gajiPokok) beserta validasi gaji pokok negatif, method hitungGaji(), dan method abstrak jenis().

PegawaiTetap mewarisi Pegawai dengan extends, memanggil super(...), dan meng-override hitungGaji() untuk menambah tunjangan masa kerja (2% per tahun, maksimal 40%).

PegawaiKontrak mewarisi Pegawai tanpa meng-override hitungGaji() karena langsung memakai gaji pokok induk.

Dosen mewarisi PegawaiTetap (multilevel inheritance) dan meng-override hitungGaji() dengan menambahkan tunjanganFungsional nominal tetap (Rp1.500.000).

PegawaiHarian mewarisi Pegawai dengan meneruskan gaji pokok 0 ke super(nip, nama, 0), lalu menghitung gaji dari upahPerHari * hariKerja.