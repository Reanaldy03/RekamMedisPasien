import { Component, Input, OnInit } from '@angular/core';
import { ModalController } from '@ionic/angular';
import { DatabaseService } from '../../services/database.service';
import { ToastController, LoadingController } from '@ionic/angular';

@Component({
  selector: 'app-penyakit-modal',
  templateUrl: './penyakit-modal.page.html',
  styleUrls: ['./penyakit-modal.page.scss'],
  standalone: false,
})
export class PenyakitModalPage implements OnInit {
  @Input() penyakit: any;
  @Input() pasienList: any[] = [];
  @Input() selectedPasienId: number | null = null;

  penyakitData = {
    pasien_id: null as number | null,
    nama_penyakit: '',
    diagnosa: '',
    tanggal: '',
    catatan: ''
  };

  isEdit: boolean = false;

  constructor(
    private modalController: ModalController,
    private databaseService: DatabaseService,
    private toastController: ToastController,
    private loadingController: LoadingController
  ) {}

  ngOnInit() {
    if (this.penyakit) {
      this.isEdit = true;
      this.penyakitData = { ...this.penyakit };
    } else if (this.selectedPasienId) {
      this.penyakitData.pasien_id = this.selectedPasienId;
    }
  }

  async savePenyakit() {
    if (!this.penyakitData.pasien_id) {
      this.showToast('Pasien harus dipilih', 'danger');
      return;
    }
    if (!this.penyakitData.nama_penyakit) {
      this.showToast('Nama penyakit harus diisi', 'danger');
      return;
    }

    const loading = await this.loadingController.create({
      message: this.isEdit ? 'Menyimpan perubahan...' : 'Menambahkan penyakit...'
    });
    await loading.present();

    if (this.isEdit) {
      this.databaseService.updatePenyakit(this.penyakit.id, this.penyakitData).subscribe({
        next: async (response) => {
          await loading.dismiss();
          if (response.success) {
            this.showToast('Data penyakit berhasil diperbarui', 'success');
            this.modalController.dismiss();
          } else {
            this.showToast('Gagal memperbarui data penyakit', 'danger');
          }
        },
        error: async (error) => {
          await loading.dismiss();
          this.showToast('Terjadi kesalahan', 'danger');
          console.error('Error:', error);
        }
      });
    } else {
      this.databaseService.addPenyakit(this.penyakitData).subscribe({
        next: async (response) => {
          await loading.dismiss();
          if (response.success) {
            this.showToast('Penyakit berhasil ditambahkan', 'success');
            this.modalController.dismiss();
          } else {
            this.showToast('Gagal menambahkan penyakit', 'danger');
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

