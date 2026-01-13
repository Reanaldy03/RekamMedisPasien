import { Component, OnInit } from '@angular/core';
import { AlertController, ToastController } from '@ionic/angular';
import { DokterService, Dokter } from '../../services/dokter.service';
import { RumahSakitService, RumahSakit } from '../../services/rumah-sakit.service';
import { AuthService } from '../../services/auth.service';

@Component({
  selector: 'app-tab3',
  templateUrl: 'tab3.page.html',
  styleUrls: ['tab3.page.scss'],
  standalone: false
})
export class Tab3Page implements OnInit {
  allData: Dokter[] = [];
  filteredData: Dokter[] = [];
  searchTerm: string = '';
  loading = false;
  rumahSakitList: RumahSakit[] = [];
  isAdmin = false;

  constructor(
    private dokterService: DokterService,
    private rumahSakitService: RumahSakitService,
    private alertController: AlertController,
    private toastController: ToastController,
    private authService: AuthService
  ) { }

  ngOnInit() {
    this.checkRole();
    this.loadRumahSakit();
    this.loadData();
  }

  checkRole() {
    const user = this.authService.currentUserValue;
    this.isAdmin = user?.role === 'admin';
  }

  ionViewWillEnter() {
    this.loadData();
  }

  loadRumahSakit() {
    this.rumahSakitService.getAll().subscribe(
      response => {
        if (response.success && response.data) {
          this.rumahSakitList = response.data;
        }
      },
      error => console.error('Error loading rumah sakit:', error)
    );
  }

  loadData() {
    this.loading = true;
    this.dokterService.getAll().subscribe(
      response => {
        if (response.success && response.data) {
          this.allData = response.data;
          this.filterData();
        }
        this.loading = false;
      },
      error => {
        console.error('Error loading dokter:', error);
        this.showToast('Gagal memuat data dokter', 'danger');
        this.loading = false;
      }
    );
  }

  filterData() {
    if (!this.searchTerm || this.searchTerm.trim() === '') {
      this.filteredData = [...this.allData];
    } else {
      const term = this.searchTerm.toLowerCase();
      this.filteredData = this.allData.filter(dokter =>
        dokter.nama.toLowerCase().includes(term) ||
        dokter.spesialisasi.toLowerCase().includes(term) ||
        (dokter.nama_rumah_sakit && dokter.nama_rumah_sakit.toLowerCase().includes(term))
      );
    }
  }

  async addDokter() {
    const rsInputs = this.rumahSakitList.map(rs => ({
      type: 'radio' as const,
      label: rs.nama,
      value: rs.id
    }));

    const alert = await this.alertController.create({
      header: 'Tambah Dokter',
      inputs: [
        { name: 'nama', placeholder: 'Nama Dokter', type: 'text' },
        { name: 'sip', placeholder: 'SIP', type: 'text' },
        { name: 'spesialisasi', placeholder: 'Spesialisasi', type: 'text' },
        { name: 'no_telp', placeholder: 'No. Telepon', type: 'tel' },
        { name: 'email', placeholder: 'Email', type: 'email' }
      ],
      buttons: [
        { text: 'Batal', role: 'cancel' },
        {
          text: 'Pilih RS',
          handler: async (data) => {
            if (!data.nama || !data.sip || !data.spesialisasi) {
              this.showToast('Mohon lengkapi data yang diperlukan', 'warning');
              return false;
            }

            const rsAlert = await this.alertController.create({
              header: 'Pilih Rumah Sakit',
              inputs: rsInputs,
              buttons: [
                { text: 'Batal', role: 'cancel' },
                {
                  text: 'Simpan',
                  handler: (rsId) => {
                    if (rsId) {
                      data.rumah_sakit_id = rsId;
                      this.saveDokter(data);
                      return true;
                    } else {
                      this.showToast('Pilih rumah sakit', 'warning');
                      return false;
                    }
                  }
                }
              ]
            });
            await rsAlert.present();
            return false;
          }
        }
      ]
    });
    await alert.present();
  }

  async editDokter(dokter: Dokter) {
    const alert = await this.alertController.create({
      header: 'Edit Dokter',
      inputs: [
        { name: 'nama', placeholder: 'Nama', type: 'text', value: dokter.nama },
        { name: 'sip', placeholder: 'SIP', type: 'text', value: dokter.sip },
        { name: 'spesialisasi', placeholder: 'Spesialisasi', type: 'text', value: dokter.spesialisasi },
        { name: 'no_telp', placeholder: 'No. Telepon', type: 'tel', value: dokter.no_telp },
        { name: 'email', placeholder: 'Email', type: 'email', value: dokter.email }
      ],
      buttons: [
        { text: 'Batal', role: 'cancel' },
        {
          text: 'Update',
          handler: (data) => {
            if (data.nama && data.sip && data.spesialisasi) {
              this.updateDokter(dokter.id, data);
              return true;
            } else {
              this.showToast('Mohon lengkapi data yang diperlukan', 'warning');
              return false;
            }
          }
        }
      ]
    });
    await alert.present();
  }

  async deleteDokter(dokter: Dokter) {
    const alert = await this.alertController.create({
      header: 'Konfirmasi Hapus',
      message: `Apakah Anda yakin ingin menghapus ${dokter.nama}?`,
      buttons: [
        { text: 'Batal', role: 'cancel' },
        {
          text: 'Hapus',
          role: 'destructive',
          handler: () => {
            this.dokterService.delete(dokter.id).subscribe(
              response => {
                if (response.success) {
                  this.showToast('Dokter berhasil dihapus', 'success');
                  this.loadData();
                }
              },
              error => {
                console.error('Error deleting:', error);
                this.showToast('Gagal menghapus dokter', 'danger');
              }
            );
          }
        }
      ]
    });
    await alert.present();
  }

  saveDokter(data: Partial<Dokter>) {
    this.dokterService.create(data).subscribe(
      response => {
        if (response.success) {
          this.showToast('Dokter berhasil ditambahkan', 'success');
          this.loadData();
        }
      },
      error => {
        console.error('Error saving:', error);
        this.showToast('Gagal menyimpan dokter', 'danger');
      }
    );
  }

  updateDokter(id: number, data: Partial<Dokter>) {
    this.dokterService.update(id, data).subscribe(
      response => {
        if (response.success) {
          this.showToast('Dokter berhasil diupdate', 'success');
          this.loadData();
        }
      },
      error => {
        console.error('Error updating:', error);
        this.showToast('Gagal mengupdate dokter', 'danger');
      }
    );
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
