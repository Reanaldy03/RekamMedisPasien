import { Component, Input, OnInit } from '@angular/core';
import { ModalController } from '@ionic/angular';
import { DatabaseService } from '../../services/database.service';
import { ToastController, LoadingController } from '@ionic/angular';

@Component({
  selector: 'app-pasien-modal',
  templateUrl: './pasien-modal.page.html',
  styleUrls: ['./pasien-modal.page.scss'],
  standalone: false,
})
export class PasienModalPage implements OnInit {
  @Input() pasien: any;

  pasienData = {
    nama: '',
    no_rm: '',
    tanggal_lahir: '',
    jenis_kelamin: '',
    alamat: '',
    no_telp: '',
    golongan_darah: ''
  };

  isEdit: boolean = false;

  constructor(
    private modalController: ModalController,
    private databaseService: DatabaseService,
    private toastController: ToastController,
    private loadingController: LoadingController
  ) {}

  ngOnInit() {
    if (this.pasien) {
      this.isEdit = true;
      this.pasienData = { ...this.pasien };
    }
  }

  async savePasien() {
    if (!this.pasienData.nama) {
      this.showToast('Nama pasien harus diisi', 'danger');
      return;
    }

    const loading = await this.loadingController.create({
      message: this.isEdit ? 'Menyimpan perubahan...' : 'Menambahkan pasien...'
    });
    await loading.present();

    if (this.isEdit) {
      this.databaseService.updatePasien(this.pasien.id, this.pasienData).subscribe({
        next: async (response) => {
          await loading.dismiss();
          if (response.success) {
            this.showToast('Data pasien berhasil diperbarui', 'success');
            this.modalController.dismiss();
          } else {
            this.showToast('Gagal memperbarui data pasien', 'danger');
          }
        },
        error: async (error) => {
          await loading.dismiss();
          this.showToast('Terjadi kesalahan', 'danger');
          console.error('Error:', error);
        }
      });
    } else {
      this.databaseService.addPasien(this.pasienData).subscribe({
        next: async (response) => {
          await loading.dismiss();
          if (response.success) {
            this.showToast('Pasien berhasil ditambahkan', 'success');
            this.modalController.dismiss();
          } else {
            this.showToast('Gagal menambahkan pasien', 'danger');
          }
        },
        error: async (error) => {
          await loading.dismiss();
          this.showToast('Terjadi kesalahan', 'danger');
          console.error('Error:', error);
        }
      });
    }
  }

  cancel() {
    this.modalController.dismiss();
  }

  private async showToast(message: string, color: string) {
    const toast = await this.toastController.create({
      message,
      duration: 2000,
      color,
      position: 'top'
    });
    toast.present();
  }
}

