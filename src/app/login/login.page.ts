import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { AuthService } from '../../services/auth.service';
import { ToastController, LoadingController, AlertController } from '@ionic/angular';

@Component({
  selector: 'app-login',
  templateUrl: './login.page.html',
  styleUrls: ['./login.page.scss'],
  standalone: false,
})
export class LoginPage implements OnInit {
  username: string = '';
  password: string = '';
  isLoginMode: boolean = true;
  showPassword: boolean = false;
  showConfirmPassword: boolean = false;
  private redirecting: boolean = false;

  registerData = {
    username: '',
    password: '',
    confirmPassword: '',
    nama: '',
    email: ''
  };

  constructor(
    private authService: AuthService,
    private router: Router,
    private toastController: ToastController,
    private loadingController: LoadingController,
    private alertController: AlertController
  ) { }

  ngOnInit() {
    const currentPath = window.location.pathname;
    if (currentPath.startsWith('/tabs')) {
      return;
    }

    if (!this.redirecting && this.authService.isLoggedIn() &&
      (this.router.url === '/login' || currentPath === '/login' || currentPath === '/')) {
      this.redirecting = true;
      this.router.navigateByUrl('/tabs/tab1', { replaceUrl: true }).catch(() => {
        window.location.href = window.location.origin + '/tabs/tab1';
      });
    }
  }

  async login() {
    if (!this.username || !this.password) {
      this.showToast('Username dan password harus diisi', 'danger');
      return;
    }

    const loading = await this.loadingController.create({
      message: 'Memproses login...'
    });
    await loading.present();

    this.authService.login(this.username, this.password).subscribe({
      next: async (response) => {
        await loading.dismiss();

        if (response.success && response.data) {
          const toast = await this.toastController.create({
            message: 'Login berhasil!',
            duration: 1000,
            color: 'success',
            position: 'top'
          });
          await toast.present();

          setTimeout(() => {
            this.redirecting = true;
            this.router.navigateByUrl('/tabs/tab1', { replaceUrl: true }).catch(() => {
              window.location.href = window.location.origin + '/tabs/tab1';
            });
          }, 500);
        } else {
          this.showToast('Username atau password salah', 'danger');
        }
      },
      error: async () => {
        await loading.dismiss();
        this.showToast('Terjadi kesalahan saat login. Pastikan API sudah berjalan.', 'danger');
      }
    });
  }

  async register() {
    if (!this.registerData.username || !this.registerData.password ||
      !this.registerData.nama || !this.registerData.email) {
      this.presentToast('Mohon lengkapi semua data', 'warning');
      return;
    }

    if (this.registerData.password !== this.registerData.confirmPassword) {
      this.presentToast('Password tidak cocok', 'danger');
      return;
    }

    const loading = await this.loadingController.create({
      message: 'Mendaftarkan akun...',
      spinner: 'circles'
    });
    await loading.present();

    this.authService.register(this.registerData).subscribe({
      next: async (res: any) => {
        await loading.dismiss();
        if (res.success) {
          const alert = await this.alertController.create({
            header: 'Berhasil',
            message: 'Registrasi berhasil! Silakan login.',
            buttons: ['OK']
          });
          await alert.present();
          this.toggleMode(); // Switch back to login
          // Clear form
          this.registerData = {
            username: '',
            password: '',
            confirmPassword: '',
            nama: '',
            email: ''
          };
        } else {
          this.presentToast(res.message || 'Registrasi gagal', 'danger');
        }
      },
      error: async (err) => {
        await loading.dismiss();
        console.error('Registration Error', err);
        const errorMessage = err.error?.message || 'Gagal terhubung ke server';
        this.presentToast(errorMessage, 'danger');
      }
    });
  }

  async presentToast(message: string, color: string = 'dark') {
    const toast = await this.toastController.create({
      message: message,
      duration: 2000,
      color: color,
      position: 'bottom'
    });
    toast.present();
  }

  toggleMode() {
    this.isLoginMode = !this.isLoginMode;
    if (this.isLoginMode) {
      this.registerData = {
        username: '',
        password: '',
        confirmPassword: '',
        nama: '',
        email: ''
      };
    } else {
      this.username = '';
      this.password = '';
    }
  }

  togglePasswordVisibility() {
    this.showPassword = !this.showPassword;
  }

  toggleConfirmPasswordVisibility() {
    this.showConfirmPassword = !this.showConfirmPassword;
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
