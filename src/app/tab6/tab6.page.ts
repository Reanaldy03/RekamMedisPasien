import { Component, OnInit } from '@angular/core';
import { PenyakitService, Penyakit } from '../../services/penyakit.service';
import { ObatService, Obat } from '../../services/obat.service';
import { AlertController, ToastController } from '@ionic/angular';
import { AuthService } from '../../services/auth.service';

@Component({
    selector: 'app-tab6',
    templateUrl: './tab6.page.html',
    styleUrls: ['./tab6.page.scss'],
    standalone: false
})
export class Tab6Page implements OnInit {
    segment = 'penyakit';

    allPenyakit: Penyakit[] = [];
    filteredPenyakit: Penyakit[] = [];
    searchPenyakit = '';

    allObat: Obat[] = [];
    filteredObat: Obat[] = [];
    searchObat = '';

    loading = false;
    isAdmin = false;

    constructor(
        private penyakitService: PenyakitService,
        private obatService: ObatService,
        private alertController: AlertController,
        private toastController: ToastController,
        private authService: AuthService
    ) { }

    ngOnInit() {
        this.checkRole();
        this.loadPenyakit();
        this.loadObat();
    }

    ionViewWillEnter() {
        this.checkRole();
        this.loadPenyakit();
        this.loadObat();
    }

    checkRole() {
        const user = this.authService.currentUserValue;
        this.isAdmin = user?.role === 'admin';
    }

    segmentChanged() {
        // Reload data when segment changes
    }

    loadPenyakit() {
        this.penyakitService.getAll().subscribe(
            response => {
                if (response.success && response.data) {
                    this.allPenyakit = response.data;
                    this.filterPenyakit();
                }
            },
            error => console.error('Error loading penyakit:', error)
        );
    }

    loadObat() {
        this.obatService.getAll().subscribe(
            response => {
                if (response.success && response.data) {
                    this.allObat = response.data;
                    this.filterObat();
                }
            },
            error => console.error('Error loading obat:', error)
        );
    }

    filterPenyakit() {
        if (!this.searchPenyakit || this.searchPenyakit.trim() === '') {
            this.filteredPenyakit = [...this.allPenyakit];
        } else {
            const term = this.searchPenyakit.toLowerCase();
            this.filteredPenyakit = this.allPenyakit.filter(p =>
                p.nama_penyakit.toLowerCase().includes(term) ||
                p.kode_icd.toLowerCase().includes(term) ||
                (p.kategori && p.kategori.toLowerCase().includes(term))
            );
        }
    }

    filterObat() {
        if (!this.searchObat || this.searchObat.trim() === '') {
            this.filteredObat = [...this.allObat];
        } else {
            const term = this.searchObat.toLowerCase();
            this.filteredObat = this.allObat.filter(o =>
                o.nama_obat.toLowerCase().includes(term) ||
                (o.nama_generik && o.nama_generik.toLowerCase().includes(term)) ||
                (o.kategori && o.kategori.toLowerCase().includes(term))
            );
        }
    }

    // --- CRUD Operations for PENYAKIT ---

    async addPenyakit() {
        const alert = await this.alertController.create({
            header: 'Tambah Penyakit',
            inputs: [
                { name: 'kode_icd', placeholder: 'Kode ICD-10', type: 'text' },
                { name: 'nama_penyakit', placeholder: 'Nama Penyakit', type: 'text' },
                { name: 'kategori', placeholder: 'Kategori', type: 'text' },
                { name: 'penanganan_umum', placeholder: 'Penanganan Umum', type: 'textarea' }
            ],
            buttons: [
                { text: 'Batal', role: 'cancel' },
                {
                    text: 'Simpan',
                    handler: (data) => {
                        if (data.kode_icd && data.nama_penyakit) {
                            this.doAddPenyakit(data);
                            return true;
                        } else {
                            this.showToast('Kode ICD dan Nama wajib diisi', 'warning');
                            return false;
                        }
                    }
                }
            ]
        });
        await alert.present();
    }

    doAddPenyakit(data: any) {
        this.penyakitService.create(data).subscribe(
            res => {
                if (res.success) {
                    this.showToast('Penyakit berhasil ditambahkan', 'success');
                    this.loadPenyakit();
                }
            },
            err => this.showToast('Gagal menambah penyakit', 'danger')
        );
    }

    async editPenyakit(item: Penyakit) {
        if (!this.isAdmin) return;
        const alert = await this.alertController.create({
            header: 'Edit Penyakit',
            inputs: [
                { name: 'kode_icd', placeholder: 'Kode ICD', value: item.kode_icd },
                { name: 'nama_penyakit', placeholder: 'Nama Penyakit', value: item.nama_penyakit },
                { name: 'kategori', placeholder: 'Kategori', value: item.kategori },
                { name: 'penanganan_umum', placeholder: 'Penanganan Umum', type: 'textarea', value: item.penanganan_umum }
            ],
            buttons: [
                { text: 'Batal', role: 'cancel' },
                {
                    text: 'Update',
                    handler: (data) => {
                        this.penyakitService.update(item.id, data).subscribe(
                            res => {
                                if (res.success) {
                                    this.showToast('Data berhasil diupdate', 'success');
                                    this.loadPenyakit();
                                }
                            }
                        );
                    }
                }
            ]
        });
        await alert.present();
    }

    async deletePenyakit(item: Penyakit) {
        const alert = await this.alertController.create({
            header: 'Hapus Penyakit',
            message: `Yakin hapus ${item.nama_penyakit}?`,
            buttons: [
                { text: 'Batal', role: 'cancel' },
                {
                    text: 'Hapus',
                    role: 'destructive',
                    handler: () => {
                        this.penyakitService.delete(item.id).subscribe(
                            res => {
                                if (res.success) {
                                    this.showToast('Data dihapus', 'success');
                                    this.loadPenyakit();
                                }
                            }
                        );
                    }
                }
            ]
        });
        await alert.present();
    }

    // --- CRUD Operations for OBAT ---

    async addObat() {
        const alert = await this.alertController.create({
            header: 'Tambah Obat',
            inputs: [
                { name: 'kode_obat', placeholder: 'Kode Obat', type: 'text' },
                { name: 'nama_obat', placeholder: 'Nama Obat', type: 'text' },
                { name: 'nama_generik', placeholder: 'Nama Generik', type: 'text' },
                { name: 'jenis', placeholder: 'Jenis (Tablet/Sirup/dll)', type: 'text' },
                { name: 'stok', placeholder: 'Stok Awal', type: 'number' },
                { name: 'satuan', placeholder: 'Satuan (Strip/Botol)', type: 'text' }
            ],
            buttons: [
                { text: 'Batal', role: 'cancel' },
                {
                    text: 'Simpan',
                    handler: (data) => {
                        if (data.nama_obat && data.kode_obat) {
                            // Default values if empty
                            if (!data.jenis) data.jenis = 'Lainnya';
                            this.doAddObat(data);
                            return true;
                        } else {
                            this.showToast('Nama dan Kode wajib diisi', 'warning');
                            return false;
                        }
                    }
                }
            ]
        });
        await alert.present();
    }

    doAddObat(data: any) {
        this.obatService.create(data).subscribe(
            res => {
                if (res.success) {
                    this.showToast('Obat berhasil ditambahkan', 'success');
                    this.loadObat();
                }
            },
            err => this.showToast('Gagal menambah obat', 'danger')
        );
    }

    async editObat(item: Obat) {
        if (!this.isAdmin) return;
        const alert = await this.alertController.create({
            header: 'Edit Obat',
            inputs: [
                { name: 'nama_obat', value: item.nama_obat, placeholder: 'Nama Obat' },
                { name: 'stok', value: item.stok, type: 'number', placeholder: 'Stok' },
                { name: 'harga_satuan', value: item.harga_satuan, type: 'number', placeholder: 'Harga' }
            ],
            buttons: [
                { text: 'Batal', role: 'cancel' },
                {
                    text: 'Update',
                    handler: (data) => {
                        this.obatService.update(item.id, data).subscribe(
                            res => {
                                if (res.success) {
                                    this.showToast('Obat diupdate', 'success');
                                    this.loadObat();
                                }
                            }
                        );
                    }
                }
            ]
        });
        await alert.present();
    }

    async deleteObat(item: Obat) {
        const alert = await this.alertController.create({
            header: 'Hapus Obat',
            message: `Yakin hapus ${item.nama_obat}?`,
            buttons: [
                { text: 'Batal', role: 'cancel' },
                {
                    text: 'Hapus',
                    role: 'destructive',
                    handler: () => {
                        this.obatService.delete(item.id).subscribe(
                            res => {
                                if (res.success) {
                                    this.showToast('Obat dihapus', 'success');
                                    this.loadObat();
                                }
                            }
                        );
                    }
                }
            ]
        });
        await alert.present();
    }

    async showToast(message: string, color: string) {
        const toast = await this.toastController.create({
            message,
            duration: 2000,
            color,
            position: 'top'
        });
        toast.present();
    }
}
