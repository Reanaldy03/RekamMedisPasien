import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { AlertController, ToastController } from '@ionic/angular';
import { AuthService, User } from '../../services/auth.service';

@Component({
    selector: 'app-profile',
    templateUrl: './profile.page.html',
    styleUrls: ['./profile.page.scss'],
    standalone: false
})
export class ProfilePage implements OnInit {
    userInfo: User = {
        id: 0,
        username: '',
        nama: '',
        email: '',
        role: 'staff',
        created_at: ''
    };

    constructor(
        private authService: AuthService,
        private router: Router,
        private alertController: AlertController,
        private toastController: ToastController
    ) { }

    ngOnInit() {
        this.loadUserInfo();
    }

    ionViewWillEnter() {
        this.loadUserInfo();
    }

    loadUserInfo() {
        const currentUser = this.authService.currentUserValue;
        if (currentUser) {
            this.userInfo = currentUser;
        } else {
            this.router.navigate(['/login']);
        }
    }

    getRoleLabel(role: string): string {
        const roles: { [key: string]: string } = {
            'admin': 'Administrator',
            'staff': 'Staff Rekam Medis',
            'dokter': 'Dokter'
        };
        return roles[role] || role;
    }

    async editProfile() {
        const alert = await this.alertController.create({
            header: 'Edit Profil',
            inputs: [
                {
                    name: 'nama',
                    type: 'text',
                    placeholder: 'Nama Lengkap',
                    value: this.userInfo.nama
                },
                {
                    name: 'email',
                    type: 'email',
                    placeholder: 'Email',
                    value: this.userInfo.email
                }
            ],
            buttons: [
                {
                    text: 'Batal',
                    role: 'cancel'
                },
                {
                    text: 'Simpan',
                    handler: (data) => {
                        if (data.nama && data.email) {
                            this.updateProfile(data.nama, data.email);
                            return true;
                        } else {
                            this.showToast('Mohon lengkapi semua field', 'warning');
                            return false;
                        }
                    }
                }
            ]
        });
        await alert.present();
    }

    async changePassword() {
        const alert = await this.alertController.create({
            header: 'Ubah Password',
            inputs: [
                {
                    name: 'oldPassword',
                    type: 'password',
                    placeholder: 'Password Lama'
                },
                {
                    name: 'newPassword',
                    type: 'password',
                    placeholder: 'Password Baru'
                },
                {
                    name: 'confirmPassword',
                    type: 'password',
                    placeholder: 'Konfirmasi Password Baru'
                }
            ],
            buttons: [
                {
                    text: 'Batal',
                    role: 'cancel'
                },
                {
                    text: 'Ubah',
                    handler: (data) => {
                        if (!data.oldPassword || !data.newPassword || !data.confirmPassword) {
                            this.showToast('Mohon lengkapi semua field', 'warning');
                            return false;
                        }

                        if (data.newPassword !== data.confirmPassword) {
                            this.showToast('Password baru tidak cocok', 'danger');
                            return false;
                        }

                        if (data.newPassword.length < 6) {
                            this.showToast('Password minimal 6 karakter', 'warning');
                            return false;
                        }

                        this.updatePassword(data.oldPassword, data.newPassword);
                        return true;
                    }
                }
            ]
        });
        await alert.present();
    }

    updateProfile(nama: string, email: string) {
        // Update local user info
        this.userInfo.nama = nama;
        this.userInfo.email = email;

        // Update dalam localStorage
        const currentUser = this.authService.currentUserValue;
        if (currentUser) {
            currentUser.nama = nama;
            currentUser.email = email;
            localStorage.setItem('currentUser', JSON.stringify(currentUser));
        }

        // TODO: Implementasi update ke server via API
        // this.userService.updateProfile(userId, { nama, email }).subscribe(...)

        this.showToast('Profil berhasil diupdate', 'success');
    }

    updatePassword(oldPassword: string, newPassword: string) {
        // TODO: Implementasi update password ke server via API
        // this.authService.changePassword(oldPassword, newPassword).subscribe(...)

        this.showToast('Password berhasil diubah', 'success');

        // Optional: Auto logout after password change
        setTimeout(() => {
            this.logout();
        }, 2000);
    }

    async logout() {
        const alert = await this.alertController.create({
            header: 'Konfirmasi Keluar',
            message: 'Apakah Anda yakin ingin keluar?',
            buttons: [
                {
                    text: 'Batal',
                    role: 'cancel'
                },
                {
                    text: 'Keluar',
                    role: 'destructive',
                    handler: () => {
                        this.authService.logout();
                        this.showToast('Anda telah keluar', 'success');
                        this.router.navigate(['/login'], { replaceUrl: true });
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
