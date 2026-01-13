import { Component, OnInit } from '@angular/core';
import { AlertController, ToastController } from '@ionic/angular';
import { RekamMedisService, RekamMedis } from '../../services/rekam-medis.service';
import { AuthService } from '../../services/auth.service';
import { PasienService } from '../../services/pasien.service';
import { DokterService } from '../../services/dokter.service';
import { PenyakitService } from '../../services/penyakit.service';

@Component({
    selector: 'app-tab5',
    templateUrl: './tab5.page.html',
    styleUrls: ['./tab5.page.scss'],
    standalone: false
})
export class Tab5Page implements OnInit {
    allData: RekamMedis[] = [];
    filteredData: RekamMedis[] = [];
    searchTerm: string = '';
    loading = false;
    canCreateVisit = false;
    isAdding = false;
    isSubmitting = false;

    // Master Data for Dropdowns
    allPasien: any[] = [];
    allDokter: any[] = [];
    allPenyakit: any[] = [];

    // Form Data
    newRecord: Partial<RekamMedis> = {
        tanggal_kunjungan: new Date().toISOString(),
        status_kunjungan: 'Rawat Jalan'
    };

    constructor(
        private rekamMedisService: RekamMedisService,
        private alertController: AlertController,
        private toastController: ToastController,
        private authService: AuthService,
        private pasienService: PasienService,
        private dokterService: DokterService,
        private penyakitService: PenyakitService
    ) { }

    ngOnInit() {
        this.checkRole();
        this.loadData();
        this.loadMasterData();
    }

    checkRole() {
        const user = this.authService.currentUserValue;
        this.canCreateVisit = user?.role === 'admin' || user?.role === 'staff';
    }

    ionViewWillEnter() {
        this.loadData();
        if (this.canCreateVisit) {
            this.loadMasterData();
        }
    }

    loadData() {
        this.loading = true;
        this.rekamMedisService.getAll().subscribe(
            response => {
                if (response.success && response.data) {
                    this.allData = response.data;
                    this.filterData();
                }
                this.loading = false;
            },
            error => {
                console.error('Error:', error);
                this.showToast('Gagal memuat data', 'danger');
                this.loading = false;
            }
        );
    }

    loadMasterData() {
        this.pasienService.getAll().subscribe(res => {
            if (res.data) this.allPasien = res.data;
        });
        this.dokterService.getAll().subscribe(res => {
            if (res.data) this.allDokter = res.data;
        });
        this.penyakitService.getAll().subscribe(res => {
            if (res.data) this.allPenyakit = res.data;
        });
    }

    filterData() {
        if (!this.searchTerm || this.searchTerm.trim() === '') {
            this.filteredData = [...this.allData];
        } else {
            const term = this.searchTerm.toLowerCase();
            this.filteredData = this.allData.filter(r =>
                r.nama_pasien?.toLowerCase().includes(term) ||
                r.diagnosa?.toLowerCase().includes(term) ||
                r.nama_dokter?.toLowerCase().includes(term)
            );
        }
    }

    addRecord() {
        console.log('Add Record Clicked');
        this.isAdding = true;
        // Generate auto number (simplified)
        const randomNum = Math.floor(Math.random() * 10000);
        this.newRecord = {
            no_rekam_medis: `RM-${new Date().getFullYear()}-${randomNum}`,
            tanggal_kunjungan: new Date().toISOString(),
            status_kunjungan: 'Rawat Jalan'
        };
    }

    cancelAdd() {
        this.isAdding = false;
        this.newRecord = {};
    }

    saveRecord() {
        if (!this.newRecord.pasien_id || !this.newRecord.dokter_id || !this.newRecord.diagnosa) {
            this.showToast('Pasien, Dokter, dan Diagnosa wajib diisi', 'warning');
            return;
        }

        // Mock mandatory fields that might be missing in simple form
        if (!this.newRecord.rumah_sakit_id && this.allDokter.length > 0) {
            const selectedDokter = this.allDokter.find(d => d.id === this.newRecord.dokter_id);
            if (selectedDokter) {
                this.newRecord.rumah_sakit_id = selectedDokter.rumah_sakit_id;
            }
        }

        if (!this.newRecord.keluhan_utama) {
            this.newRecord.keluhan_utama = '-';
        }

        this.isSubmitting = true;
        this.rekamMedisService.create(this.newRecord).subscribe(
            res => {
                this.isSubmitting = false;
                if (res.success) {
                    this.showToast('Rekam Medis berhasil dibuat', 'success');
                    this.isAdding = false;
                    this.loadData();
                } else {
                    this.showToast('Gagal menyimpan: ' + (res.message || 'Error API'), 'danger');
                }
            },
            err => {
                this.isSubmitting = false;
                console.error(err);
                this.showToast('Terjadi kesalahan koneksi', 'danger');
            }
        );
    }

    async viewDetail(record: RekamMedis) {
        let msg = `👤 PASIEN\n${record.nama_pasien}\n\n`;
        msg += `👨‍⚕️ DOKTER\n${record.nama_dokter}\n\n`;
        msg += `🏥 DIAGNOSA\n${record.nama_penyakit || record.diagnosa}\n\n`;
        msg += `📝 KELUHAN\n${record.keluhan_utama}\n\n`;
        msg += `📅 TANGGAL\n${new Date(record.tanggal_kunjungan).toLocaleDateString('id-ID')}\n`;

        if (record.resep_obat && record.resep_obat.length > 0) {
            msg += `\n💊 RESEP OBAT\n`;
            record.resep_obat.forEach(r => {
                msg += `• ${r.nama_obat} (${r.dosis}, ${r.frekuensi})\n`;
            });
        }

        const alert = await this.alertController.create({
            header: 'Detail Rekam Medis',
            message: msg,
            cssClass: 'custom-alert',
            buttons: ['Tutup']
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
