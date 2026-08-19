// -> Perulangan while
// var ulang = true;
// while (ulang === true) {
//     console.log("Hello World");
//     ulang = confirm("Lagi ?");
// }

// ------------------------------------

// -> Pop up pengisian / input
// prompt("Silahkan isi : ");

// -> Pop up pemberitahuan
// alert('Anda sudah masuk');

// -> Pop up konfirmasi
// confirm('Apakah sudah selesai ?');

// ------------------------------------

// -> Pengulangan while
// var noAngkot = 1;
// var jmlAngkot = 10;
// while (noAngkot <= jmlAngkot) {
//     console.log("Angkot No. " + noAngkot + " beroperasi dengan baik");
//     noAngkot++;
// }

// ------------------------------------

// -> Pengulangan for
// var jmlAngkot = 10;
// var angkotBeroperasi = 6;
// var noAngkot = 1;
// while (noAngkot <= angkotBeroperasi) {
//     console.log("Angkot No. " + noAngkot + " beroperasi dengan baik");
//     noAngkot++;
// }
// for (noAngkot = angkotBeroperasi + 1; noAngkot <= jmlAngkot; noAngkot++) {
//     console.log("Angkot No. " + noAngkot + " sedang tidak beroperasi");
// }

// ------------------------------------

// -> Pengulangan if
// var angka = 5;
// if (angka % 2 === 0) {
//     alert(angka + ' adalah bilangan GENAP');
// } else {
//     alert(angka + ' adalah bilangan GANJIL');
// }

// var jmlAngkot = 10;
// var angkotBeroperasi = 6;
// for (noAngkot = 1; noAngkot <= jmlAngkot; noAngkot++) {
//     if (noAngkot <= 6){
//         console.log("Angkot No. " + noAngkot + " beroperasi dengan baik");
//     }else {
//     console.log("Angkot No. " + noAngkot + " sedang tidak beroperasi");
//     }
// }

// ------------------------------------

// -> Pengulangan else if
// var angka = prompt('Masukkan angka : ');
// if (angka % 2 === 0) {
//     alert(angka + ' adalah bilangan GENAP');
// } else if (angka % 2 === 1){
//     alert(angka + ' adalah bilangan GANJIL');
// } else {
//     alert('yang dimasukkan bukan angka');
// }

// var jmlAngkot = 10;
// var angkotBeroperasi = 6;
// for (noAngkot = 1; noAngkot <= jmlAngkot; noAngkot++) {
//     if (noAngkot <= 6 && noAngkot !== 5) {
//         console.log("Angkot No. " + noAngkot + " beroperasi dengan baik");
//     } else if (noAngkot === 5 || noAngkot === 8 || noAngkot === 10){
//         console.log("Angkot No. " + noAngkot + " sedang lembur");
//     } else {
//         console.log("Angkot No. " + noAngkot + " sedang tidak beroperasi");
//     }
// }

// ------------------------------------

// -> Switch Case
// var item = prompt('Masukkan makanan / minuman : \n (cth : Nasi, Daging, Susu, Hamburger, Softdrink)');
// switch (item) {
//     case 'Nasi':
//         alert('Makanan sehat');
//         break;
//     case 'Daging':
//         alert('Makanan sehat');
//         break;
//     case 'Susu':
//         alert('Minuman sehat');
//         break;
//     case 'Hamburger':
//         alert('Makanan tidak sehat');
//         break;
//     case 'Softdrink':
//         alert('Minuman tidak sehat');
//         break;
//     default:
//         alert('Yang anda masukkan salah');
//         break;
// }

// ------------------------------------

// -> Pengkondisian bersarang
// var s = '';
// for (i = 0; i < 10; i++) {
//     for (j = 0; j < i; j++) {
//         s += ' * ';
//     }
//     s += '\n';
// }
// console.log(s);

// ------------------------------------

// -> Permainan Javascript
// var ulang = true;
// while (ulang) {
//     var player = prompt('Pilih : gajah, semut, orang');

//     var comp = Math.random();
//     if (comp < 0.34) {
//         comp = 'gajah';
//     } else if (comp >= 0.34 && comp < 0.67){
//         comp = 'orang';
//     } else {
//         comp = 'semut';
//     }

//     var hasil = '';

//     if (player == comp) {
//         hasil = 'SERI !';
//     } else if (player == 'gajah'){
//         // if (comp == 'orang') { // Tidak menggunakan ternary
//         //     hasil = 'Menang';
//         // } else {
//         //     hasil == 'Kalah';
//         // }
//         hasil = (comp == 'orang') ? 'Menang' : 'Kalah'; // Menggunakan ternary
//     } else if (player == 'orang'){
//         // if (comp == 'gajah') { // Tidak menggunakan ternary
//         //     hasil = 'Kalah';
//         // } else {
//         //     hasil = 'Menang';
//         // }
//         hasil = (comp == 'gajah') ? 'Kalah' : 'Menang'; // Menggunakan ternary
//     } else if (player == 'semut'){
//         // if (comp == 'orang') { // Tidak menggunakan ternary
//         //     hasil = 'Kalah';
//         // } else {
//         //     hasil = 'Menang';
//         // }
//         hasil = (comp == 'orang') ? 'Kalah' : 'Menang'; // Menggunakan ternary
//     } else{
//         hasil = 'Tidak ada dalam pilihan';
//     }

//     alert('Player memilih ' + player + ' dan computer memilih ' + comp + '\nMaka hasilnya = ' + hasil);

//     ulang = confirm('Ulangi lagi ?');
// }
//     alert('Permainan selesai');

// ------------------------------------

// -> Pemanggilan isi variable nama
// var nama = 'Muhammad Rizky Choerul';
// console.log(nama.charAt(5));

// ------------------------------------

// -> Angka matematika secara random
// var bilangan = Math.random();
// console.log(bilangan);

// ------------------------------------

// -> Function
// function VolumeKubus(a, b) {
//     var total, VolumeA, VolumeB;
    
//     VolumeA = a * a * a;
//     VolumeB = b * b * b;

//     total = VolumeA + VolumeB;
    
//     return total;
// }
// alert(VolumeKubus(8, 3));
// alert(VolumeKubus(10, 10));

// ------------------------------------

// -> Parameter dan Argument
// function tambah(a, b) {
//     return a + b;
// }

// function kali(a, b) {
//     return a * b;
// }
// var a = parseInt(prompt('Masukkan angka pertama : '));
// var b = parseInt(prompt('Masukkan angka kedua : '));
// var hasil = kali(tambah(1,2), tambah(3,4));
// console.log(hasil);

// ------------------------------------

// -> Arguments
// function tambah() {
//     var hasil = 0;
//     for (var i = 0; i < arguments.length; i++) {
//         hasil += arguments[i];        
//     }
//     return hasil;
// }
// var coba = tambah(1,2,3);
// console.log(coba);

// ------------------------------------

// -> Refactory
// function VolumeKubus(a, b) {
//     total = a * a * a + b * b * b;
//     return total;
// }
// alert(VolumeKubus(8, 3));

// ------------------------------------

// -> Recursif
// for (var i = 10; i >= 1; i--) {
//     console.log(i);
// }

// function tampilAngka(n) {
//     if (n === 0) {
//         return;
//     }
//     console.log(n);
//     return tampilAngka(n-1);
// }

// tampilAngka(10);

// function faktorial(n) {
//     if (n === 0) {
//         return 1;
//     }
//     return n * faktorial(n-1);
// }

// ------------------------------------

// -> Declaration & Expression
// declaration('Rizky');
// function declaration(nama) {
//     alert('Halo ' + nama);
// }

// function expression(nama) {
//     alert('Halo ' + nama);
// }
// expression('Rizky');

// ------------------------------------

// -> Menipulasi array

// -> 1. Menambah isi array
// var arr = [];
// arr[0] = "Rizky";
// arr[1] = "Aldy";
// arr[2] = "Azril";
// console.log(arr);

// -> 2. Menghapus isi array
// var arr = [
//     "Rizky",
//     "Aldy",
//     "Azril"
// ];
// arr[1] = undefined;
// console.log(arr);

// -> 3. Menampilkan isi array
// var arr = [
//     "Rizky",
//     "Aldy",
//     "Azril",
//     "Ivan"
// ];
// for (var i = 0; i < arr.length; i++) {
//     console.log("Mahasiswa ke - " + [i] + " : " + arr[i]);
// }

// ------------------------------------

// -> Method array
// var arr = ["Rizky","Aldy","Azril","Reza","Ivan"];
// var arr2 = [1,3,2,5,4,6,8,9,7,10];
// -> 1. Join
// console.log(arr.join());

// -> 2. Push
// arr.push('Gunawan');
// console.log(arr.join());

// -> 3. Pop
// arr.pop();
// console.log(arr.join());

// -> 4. Unshift
// arr.unshift('Rifky');
// console.log(arr.join());

// -> 5. Shift
// arr.shift();
// console.log(arr.join());

// -> 6. Splice(first index, delete/no, add 1 or more)
// arr.splice(2, 0, 'Reza');
// console.log(arr.join());

// -> 7. Slice(first index, last index)
// var arr2 = arr.slice(1, 3);
// console.log(arr.join());
// console.log(arr2.join());

// -> 8. ForEach
// arr.forEach(function(elm) { // 1 version ForEach
//     console.log(elm);
// });

// arr.forEach(function(elm, num) { // 2 version ForEach
//     console.log("Mahasiswa Ke " + (num+1) + " adalah " + elm);
// });

// -> 9. Map
// var arr3 = arr2.map(function(num) {
//     return num * 2;
// });
// console.log(arr3.join());

// -> 10. Sort
// var arr3 = arr2.sort();
// console.log(arr3.join());

// -> 11. Filter (mencari banyak nilai)
// var arr3 = arr2.filter(function(x){
//     return x > 5;
// });
// console.log(arr3.join() + ' (Filter)');

// -> 12. Find (mencari satu nilai)
// var arr3 = arr2.find(function(x){
//     return x > 5;
// });
// console.log(arr3 + ' (Find)');

// ------------------------------------

// -> Program kelola penumpang
// var penumpang = [];
// var tambahPenumpang = function(namaPenumpang, penumpang){
//     // Jika angkot kosong
//     if (penumpang.length == 0){
//         // Tambah penumpang di awal array
//         penumpang.push(namaPenumpang);
//         // Kembalikan isi array & keluar dari function
//         return penumpang;
//     }
//     // Selain dari itu
//     else {
//         // Telusuri seluruh kursi dari awal
//         for (var i = 0; i < penumpang.length; i++){
//             // Jika ada kursi kosong
//             if (penumpang[i] == undefined){
//                 // Tambah penumpang di kursi tersebut
//                 penumpang[i] = namaPenumpang;
//                 // Kembalikan isi array & keluar dari function
//                 return penumpang;
//             }
//             // Jika sudah ada nama yang sama
//             else if (penumpang[i] == namaPenumpang){
//                 // Tampilkan pesan kesalahan
//                 console.log(namaPenumpang + ' sudah ada');
//                 // Kembalikan isi array & keluar dari function
//                 return penumpang;
//             }
//             // Jika seluruh kursi terisi
//             else if (i == penumpang.length - 1) {
//                 // Tambah penumpang di akhir array
//                 penumpang.push(namaPenumpang);
//                 // Kembalikan isi array & keluar dari function
//                 return penumpang;
//             }
//         }
//     }
// };

// var hapusPenumpang = function(namaPenumpang, penumpang){
//     // Jika angkot kosong
//     if (penumpang.length == 0){
//         // Tampil pesan angkot kosong
//         console.log('angkot masih kosong');
//         // Kembalikan isi array & keluar dari function
//         return penumpang;
//     }
//     // Selain dari itu
//     else {
//         // Telusuri seluruh kursi dari awal
//         for (var i = 0; i < penumpang.length; i++){
//             // Jika nama penumpang sesuai
//             if (penumpang[i] == namaPenumpang){
//                 // Hapus penumpang dengan ubah nama jadi undefined
//                 penumpang[i] = undefined;
//                 // Kembalikan isi array & keluar dari function
//                 return penumpang;
//             // Jika tidak ada nama yang sesuai
//             } else if (i == penumpang.length - 1){
//                 // Tampil pesan kesalahan
//                 console.log(namaPenumpang + ' tidak ada');
//                 // Kembalikan isi array & keluar dari function
//                 return penumpang;
//             }
//         }
//     }
// };

// ------------------------------------

// -> Object
// var mhs = {
//     nama : "Rizky Choerul",
//     umur : 22,
//     ip : [3.00, 2.50, 3.20],
//     alamat : {
//         jalan : "Jl. abimanyu 2",
//         kota : "Cianjur",
//         provinsi : "Jawa Barat"
//     }
// }

// ------------------------------------

// -> Object Literal
// var mhs = {
//     nama : "Rizky Choerul",
//     npm : "5520120049",
//     email : "rcf2512@gmail.com",
//     jurusan : "Teknik Informatika"
// };

// let mahasiswa = {
//     nama : 'Rizky Choerul',
//     energi : 10,
//     makan : function(porsi) {
//         this.energi = this.energi + porsi;
//         this.energi += porsi
//         console.log(`Selamat makan ${this.nama}`);
//     }
// };

// ------------------------------------

// -> Function Declaration
// function ObjectMahasiswa(nama, npm, email, jurusan) {
//     var mhs = {};
//     mhs.nama = nama;
//     mhs.npm = npm;
//     mhs.email = email;
//     mhs.jurusan = jurusan;
//     return mhs;
// };
// var mhs1 = ObjectMahasiswa('Rizky Choerul', '5520120049', 'rcf2512@gmail.com', 'Teknik Informatika');

// const methodMahasiswa = {
//     makan : function(porsi) {
//         this.energi += porsi;
//         console.log(`Selamat makan ${this.nama}`);
//     },
//     main : function(jam) {
//         this.energi -= jam;
//         console.log(`Energi ${this.nama} berkurang`);
//     },
//     tidur : function(jam) {
//         this.energi += jam;
//         console.log(`Selamat tidur ${this.nama}`);
//     }
// };

// function Mahasiswa(nama, energi) {
//     let mahasiswa = Object.create(methodMahasiswa);
//     mahasiswa.nama = nama;
//     mahasiswa.energi = energi;
    
//     return mahasiswa;
// };

// let mhs = Mahasiswa('Rizky', 10);

// ------------------------------------

// -> Constructor
// function Mahasiswa(nama, npm, email, jurusan) {
//     this.nama = nama;
//     this.npm = npm;
//     this.email = email;
//     this.jurusan = jurusan; 
// };

// var mhs2 = new Mahasiswa('Rizky Choerul', '5520120049', 'rcf2512@gmail.com', 'Teknik Informatika');

// function Mahasiswa(nama, energi) {
//     this.nama = nama;
//     this.energi = energi;
// }

// Mahasiswa.prototype.makan = function(porsi) {
//     this.energi += porsi;
//     return`Selamat makan ${this.nama}`;
// }

// Mahasiswa.prototype.main = function(jam) {
//     this.energi -= jam;
//     `Energi ${this.nama} berkurang`;
// }

// Mahasiswa.prototype.tidur = function(jam) {
//     this.energi += jam * 2;
//     return `Selamat tidur ${this.nama}`;
// }

// let mhs = new Mahasiswa('Rizky', 10);

// ------------------------------------

// -> Latihan Object
// function Angkot(supir, rute, penumpang, kas) {
//     this.supir = supir;
//     this.rute = rute;
//     this.penumpang = penumpang;
//     this.kas = kas;

//     this.penumpangNaik = function(namaPenumpang) {
//         this.penumpang.push(namaPenumpang);
//         return this.penumpang;
//     }
//     this.penumpangTurun = function(namaPenumpang, bayar) {
//         if (this.penumpang.length === 0) {
//             alert('angkot masih kosong');
//             return false;
//         }
//         for (var i = 0; i < this.penumpang.length; i++) {
//             if (this.penumpang[i] == namaPenumpang) {
//                 this.penumpang[i] = undefined;
//                 this.kas += bayar;
//                 return this.penumpang;
//             }
//         }
//     }
// }
// var angkot1 = new Angkot("Rizky", ["Gunteng", "Bojong"], [], 0);
// var angkot2 = new Angkot("Aldy", ["Cipanas", "Panembong"], [], 0);

// ------------------------------------

// -> Execution context, Hoisting, Scope
// var nama = "Rizky Choerul";
// var umur = 22;

// console.log(sayHello());
// function sayHello() {
//     return `Nama saya ${nama} dan umur saya ${umur}`;
// };

// var nama = "Rizky Choerul";
// var instagram = "rizky_c.f";

// function cetakURL(instagram) {
//     var instagramURL = "http://instagram.com/";
//     return instagramURL + instagram;
// }

// console.log(cetakURL(instagram));

// function a() {
//     console.log('ini a');

//     function b() {
//         console.log('ini b');

//         function c() {
//             console.log('ini c');
//         }
//         c();
//     }
//     b();
// }
// a();

// function satu() {
//     var nama = "Rizky Choerul";
//     console.log(nama);
// }

// function dua() {
//     console.log(nama);
// }

// console.log(nama);
// var nama = "Reza";
// satu();
// dua('Aldy');
// console.log(nama);

// ------------------------------------

// -> Closure
// function init() {
//     let nama = "Rizky Choerul";
//     function tampilNama() {
//         console.log(nama);
//     }
//     tampilNama();
// }
// init();

// function Salam(waktu) {
//     return function(nama) {
//         console.log(`Selamat ${waktu} ${nama}`);
//     }
// }

// let Pagi = Salam('pagi');
// let Siang = Salam('siang');
// let Malam = Salam('malam');

// Pagi('Rizky');

let add = (function () {
    let counter = 0;
    return function () {
        return ++counter;
    }
})();

console.log(add());
console.log(add());
console.log(add());
console.log(add());
console.log(add());