import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { PasienService } from '../../services/pasien.service';
import { DokterService } from '../../services/dokter.service';
import { RumahSakitService } from '../../services/rumah-sakit.service';
import { RekamMedisService, RekamMedis } from '../../services/rekam-medis.service';
import { AuthService } from '../../services/auth.service';

@Component({
  selector: 'app-tab1',
  templateUrl: 'tab1.page.html',
  styleUrls: ['tab1.page.scss'],
  standalone: false
})
export class Tab1Page implements OnInit {
  userName: string = 'User';

  stats = {
    totalPasien: 0,
    totalDokter: 0,
    totalRumahSakit: 0,
    totalRekamMedis: 0
  };

  recentRecords: RekamMedis[] = [];
  loading = false;

  constructor(
    private router: Router,
    private authService: AuthService,
    private pasienService: PasienService,
    private dokterService: DokterService,
    private rumahSakitService: RumahSakitService,
    private rekamMedisService: RekamMedisService
  ) { }

  ngOnInit() {
    const currentUser = this.authService.currentUserValue;
    this.userName = currentUser ? currentUser.nama : 'User';
    this.loadDashboardData();
  }

  goToProfile() {
    this.router.navigate(['/profile']);
  }

  ionViewWillEnter() {
    this.loadDashboardData();
  }

  loadDashboardData() {
    this.loading = true;

    // Load statistics
    this.pasienService.getAll().subscribe(
      response => {
        if (response.success && response.data) {
          this.stats.totalPasien = response.data.length;
        }
      },
      error => console.error('Error loading pasien:', error)
    );

    this.dokterService.getAll().subscribe(
      response => {
        if (response.success && response.data) {
          this.stats.totalDokter = response.data.length;
        }
      },
      error => console.error('Error loading dokter:', error)
    );

    this.rumahSakitService.getAll().subscribe(
      response => {
        if (response.success && response.data) {
          this.stats.totalRumahSakit = response.data.length;
        }
      },
      error => console.error('Error loading rumah sakit:', error)
    );

    this.rekamMedisService.getAll().subscribe(
      response => {
        if (response.success && response.data) {
          this.stats.totalRekamMedis = response.data.length;
          // Get 5 most recent records
          this.recentRecords = response.data.slice(0, 5);
        }
        this.loading = false;
      },
      error => {
        console.error('Error loading rekam medis:', error);
        this.loading = false;
      }
    );
  }
}
