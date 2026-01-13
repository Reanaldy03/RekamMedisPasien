import { Component, OnInit } from '@angular/core';
import { AlertController, ToastController } from '@ionic/angular';
import { PasienService, Pasien } from '../../services/pasien.service';
import { AuthService } from '../../services/auth.service';

@Component({
  selector: 'app-tab4',
  templateUrl: 'tab4.page.html',
  styleUrls: ['tab4.page.scss'],
  standalone: false
})
export class Tab4Page implements OnInit {
  allData: Pasien[] = [];
  filteredData: Pasien[] = [];
  searchTerm: string = '';
  loading = false;
  canEdit = false;

  constructor(
    private pasienService: PasienService,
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
    this.canEdit = user?.role === 'admin' || user?.role === 'staff';
  }

  ionViewWillEnter() {
    this.loadData();
  }

  loadData() {
    this.loading = true;
    this.pasienService.getAll().subscribe(
      response => {
        if (response.success && response.data) {
          this.allData = response.data;
          this.filterData();
        }
        this.loading = false;
      },
      error => {
        console.error('Error:', error);
        this.showToast('Gagal memuat data pasien', 'danger');
        this.loading = false;
      }
    );
  }

  filterData() {
    if (!this.searchTerm || this.searchTerm.trim() === '') {
      this.filteredData = [...this.allData];
    } else {
      const term = this.searchTerm.toLowerCase();
      this.filteredData = this.allData.filter(p =>
        p.nama.toLowerCase().includes(term) ||
        p.no_rm.toLowerCase().includes(term) ||
        (p.nik && p.nik.toLowerCase().includes(term))
      );
    }
  }

  getAge(birthDate: string): number {
    const today = new Date();
    const birth = new Date(birthDate);
    let age = today.getFullYear() - birth.getFullYear();
    const monthDiff = today.getMonth() - birth.getMonth();
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
      age--;
    }
    return age;
  }

  async addPasien() {
    const alert = await this.alertController.create({
      header: 'Tambah Pasien',
      inputs: [
        { name: 'no_rm', placeholder: 'No. Rekam Medis', type: 'text' },
        { name: 'nama', placeholder: 'Nama Lengkap', type: 'text' },
        { name: 'tanggal_lahir', placeholder: 'Tanggal Lahir (YYYY-MM-DD)', type: 'date' },
        {
          name: 'jenis_kelamin',
          type: 'radio',
          label: 'Laki-laki',
          value: 'L'
        },
        {
          name: 'jenis_kelamin',
          type: 'radio',
          label: 'Perempuan',
          value: 'P'
        },
        { name: 'alamat', placeholder: 'Alamat', type: 'textarea' },
        { name: 'no_telp', placeholder: 'No. Telepon', type: 'tel' }
      ],
      buttons: [
        { text: 'Batal', role: 'cancel' },
        {
          text: 'Simpan',
          handler: (data) => {
            if (data.no_rm && data.nama && data.tanggal_lahir && data.jenis_kelamin && data.alamat) {
              this.savePasien(data);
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

  async editPasien(pasien: Pasien) {
    const alert = await this.alertController.create({
      header: 'Edit Pasien',
      inputs: [
        { name: 'nama', placeholder: 'Nama', type: 'text', value: pasien.nama },
        { name: 'tanggal_lahir', placeholder: 'Tanggal Lahir', type: 'date', value: pasien.tanggal_lahir },
        { name: 'alamat', placeholder: 'Alamat', type: 'textarea', value: pasien.alamat },
        { name: 'no_telp', placeholder: 'No. Telepon', type: 'tel', value: pasien.no_telp }
      ],
      buttons: [
        { text: 'Batal', role: 'cancel' },
        {
          text: 'Update',
          handler: (data) => {
            this.updatePasien(pasien.id, data);
          }
        }
      ]
    });
    await alert.present();
  }

  async deletePasien(pasien: Pasien) {
    const alert = await this.alertController.create({
      header: 'Konfirmasi Hapus',
      message: `Hapus ${pasien.nama}?`,
      buttons: [
        { text: 'Batal', role: 'cancel' },
        {
          text: 'Hapus',
          role: 'destructive',
          handler: () => {
            this.pasienService.delete(pasien.id).subscribe(
              response => {
                if (response.success) {
                  this.showToast('Pasien berhasil dihapus', 'success');
                  this.loadData();
                }
              },
              error => this.showToast('Gagal menghapus', 'danger')
            );
          }
        }
      ]
    });
    await alert.present();
  }

  savePasien(data: Partial<Pasien>) {
    this.pasienService.create(data).subscribe(
      response => {
        if (response.success) {
          this.showToast('Pasien berhasil ditambahkan', 'success');
          this.loadData();
        }
      },
      error => this.showToast('Gagal menyimpan', 'danger')
    );
  }

  updatePasien(id: number, data: Partial<Pasien>) {
    this.pasienService.update(id, data).subscribe(
      response => {
        if (response.success) {
          this.showToast('Pasien berhasil diupdate', 'success');
          this.loadData();
        }
      },
      error => this.showToast('Gagal mengupdate', 'danger')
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
