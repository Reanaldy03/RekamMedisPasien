import { Component, OnInit } from '@angular/core';
import { ModalController, AlertController, ToastController } from '@ionic/angular';
import { RumahSakitService, RumahSakit } from '../../services/rumah-sakit.service';
import { AuthService } from '../../services/auth.service';

@Component({
  selector: 'app-tab2',
  templateUrl: 'tab2.page.html',
  styleUrls: ['tab2.page.scss'],
  standalone: false
})
export class Tab2Page implements OnInit {
  allData: RumahSakit[] = [];
  filteredData: RumahSakit[] = [];
  searchTerm: string = '';
  loading = false;
  isAdmin = false;

  constructor(
    private rumahSakitService: RumahSakitService,
    private modalController: ModalController,
    private alertController: AlertController,
    private toastController: ToastController,
    private authService: AuthService
  ) { }

  ngOnInit() {
    this.checkRole();
    this.loadData();
  }

  checkRole() {
    const user = this.authService.currentUserValue;
    this.isAdmin = user?.role === 'admin';
  }

  ionViewWillEnter() {
    this.loadData();
  }

  loadData() {
    this.loading = true;
    this.rumahSakitService.getAll().subscribe(
      response => {
        if (response.success && response.data) {
          this.allData = response.data;
          this.filterData();
        }
        this.loading = false;
      },
      error => {
        console.error('Error loading rumah sakit:', error);
        this.showToast('Gagal memuat data rumah sakit', 'danger');
        this.loading = false;
      }
    );
  }

  filterData() {
    if (!this.searchTerm || this.searchTerm.trim() === '') {
      this.filteredData = [...this.allData];
    } else {
      const term = this.searchTerm.toLowerCase();
      this.filteredData = this.allData.filter(rs =>
        rs.nama.toLowerCase().includes(term) ||
        rs.kode_rs.toLowerCase().includes(term) ||
        (rs.kota && rs.kota.toLowerCase().includes(term))
      );
    }
  }

  async addRumahSakit() {
    const alert = await this.alertController.create({
      header: 'Tambah Rumah Sakit',
      inputs: [
        { name: 'kode_rs', placeholder: 'Kode RS', type: 'text' },
        { name: 'nama', placeholder: 'Nama Rumah Sakit', type: 'text' },
        { name: 'alamat', placeholder: 'Alamat', type: 'textarea' },
        { name: 'kota', placeholder: 'Kota', type: 'text' },
        { name: 'provinsi', placeholder: 'Provinsi', type: 'text' },
        { name: 'no_telp', placeholder: 'No. Telepon', type: 'tel' },
        { name: 'email', placeholder: 'Email', type: 'email' }
      ],
      buttons: [
        { text: 'Batal', role: 'cancel' },
        {
          text: 'Simpan',
          handler: (data) => {
            if (data.kode_rs && data.nama && data.alamat && data.no_telp) {
              this.saveRumahSakit(data);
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

  async editRumahSakit(rs: RumahSakit) {
    const alert = await this.alertController.create({
      header: 'Edit Rumah Sakit',
      inputs: [
        { name: 'kode_rs', placeholder: 'Kode RS', type: 'text', value: rs.kode_rs },
        { name: 'nama', placeholder: 'Nama', type: 'text', value: rs.nama },
        { name: 'alamat', placeholder: 'Alamat', type: 'textarea', value: rs.alamat },
        { name: 'kota', placeholder: 'Kota', type: 'text', value: rs.kota },
        { name: 'provinsi', placeholder: 'Provinsi', type: 'text', value: rs.provinsi },
        { name: 'no_telp', placeholder: 'No. Telepon', type: 'tel', value: rs.no_telp },
        { name: 'email', placeholder: 'Email', type: 'email', value: rs.email }
      ],
      buttons: [
        { text: 'Batal', role: 'cancel' },
        {
          text: 'Update',
          handler: (data) => {
            if (data.nama && data.alamat) {
              this.updateRumahSakit(rs.id, data);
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

  async deleteRumahSakit(rs: RumahSakit) {
    const alert = await this.alertController.create({
      header: 'Konfirmasi Hapus',
      message: `Apakah Anda yakin ingin menghapus ${rs.nama}?`,
      buttons: [
        { text: 'Batal', role: 'cancel' },
        {
          text: 'Hapus',
          role: 'destructive',
          handler: () => {
            this.rumahSakitService.delete(rs.id).subscribe(
              response => {
                if (response.success) {
                  this.showToast('Rumah sakit berhasil dihapus', 'success');
                  this.loadData();
                }
              },
              error => {
                console.error('Error deleting:', error);
                this.showToast('Gagal menghapus rumah sakit', 'danger');
              }
            );
          }
        }
      ]
    });
    await alert.present();
  }

  saveRumahSakit(data: Partial<RumahSakit>) {
    this.rumahSakitService.create(data).subscribe(
      response => {
        if (response.success) {
          this.showToast('Rumah sakit berhasil ditambahkan', 'success');
          this.loadData();
        }
      },
      error => {
        console.error('Error saving:', error);
        this.showToast('Gagal menyimpan rumah sakit', 'danger');
      }
    );
  }

  updateRumahSakit(id: number, data: Partial<RumahSakit>) {
    this.rumahSakitService.update(id, data).subscribe(
      response => {
        if (response.success) {
          this.showToast('Rumah sakit berhasil diupdate', 'success');
          this.loadData();
        }
      },
      error => {
        console.error('Error updating:', error);
        this.showToast('Gagal mengupdate rumah sakit', 'danger');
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
