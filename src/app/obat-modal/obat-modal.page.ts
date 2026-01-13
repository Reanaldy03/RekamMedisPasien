import { Component, Input, OnInit } from '@angular/core';
import { ModalController } from '@ionic/angular';
import { DatabaseService } from '../../services/database.service';
import { ToastController, LoadingController } from '@ionic/angular';

@Component({
  selector: 'app-obat-modal',
  templateUrl: './obat-modal.page.html',
  styleUrls: ['./obat-modal.page.scss'],
  standalone: false,
})
export class ObatModalPage implements OnInit {
  @Input() obat: any;
  @Input() pasienList: any[] = [];
  @Input() selectedPasienId: number | null = null;

  obatData = {
    pasien_id: null as number | null,
    nama_obat: '',
    dosis: '',
    aturan_pakai: '',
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
    if (this.obat) {
      this.isEdit = true;
      this.obatData = { ...this.obat };
    } else if (this.selectedPasienId) {
      this.obatData.pasien_id = this.selectedPasienId;
    }
  }

  async saveObat() {
    if (!this.obatData.pasien_id) {
      this.showToast('Pasien harus dipilih', 'danger');
      return;
    }
    if (!this.obatData.nama_obat) {
      this.showToast('Nama obat harus diisi', 'danger');
      return;
    }

    const loading = await this.loadingController.create({
      message: this.isEdit ? 'Menyimpan perubahan...' : 'Menambahkan obat...'
    });
    await loading.present();

    if (this.isEdit) {
      this.databaseService.updateObat(this.obat.id, this.obatData).subscribe({
        next: async (response) => {
          await loading.dismiss();
          if (response.success) {
            this.showToast('Data obat berhasil diperbarui', 'success');
            this.modalController.dismiss();
          } else {
            this.showToast('Gagal memperbarui data obat', 'danger');
          }
        },
        error: async (error) => {
          await loading.dismiss();
          this.showToast('Terjadi kesalahan', 'danger');
          console.error('Error:', error);
        }
      });
    } else {
      this.databaseService.addObat(this.obatData).subscribe({
        next: async (response) => {
          await loading.dismiss();
          if (response.success) {
            this.showToast('Obat berhasil ditambahkan', 'success');
            this.modalController.dismiss();
          } else {
            this.showToast('Gagal menambahkan obat', 'danger');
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

