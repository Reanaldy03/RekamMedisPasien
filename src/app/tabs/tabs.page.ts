import { Component, OnInit } from '@angular/core';
import { AuthService } from '../../services/auth.service';
import { Router } from '@angular/router';
import { ToastController } from '@ionic/angular';

@Component({
  selector: 'app-tabs',
  templateUrl: 'tabs.page.html',
  styleUrls: ['tabs.page.scss'],
  standalone: false,
})
export class TabsPage implements OnInit {
  username: string = '';
  isAdmin: boolean = false;
  isStaff: boolean = false;
  isDokter: boolean = false;

  constructor(
    private authService: AuthService,
    private router: Router,
    private toastController: ToastController
  ) { }

  ngOnInit() {
    const currentUser = this.authService.currentUserValue;
    if (currentUser) {
      this.username = currentUser.nama;
      this.isAdmin = currentUser.role === 'admin';
      this.isStaff = currentUser.role === 'staff';
      this.isDokter = currentUser.role === 'dokter';
    }
  }

  async logout() {
    this.authService.logout();
    const toast = await this.toastController.create({
      message: 'Anda telah logout',
      duration: 2000,
      color: 'success',
      position: 'top'
    });
    toast.present();
    this.router.navigate(['/login']);
  }
}
