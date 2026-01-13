import { Injectable } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../environments/environment';

@Injectable({
  providedIn: 'root'
})
export class DatabaseService {
  private apiUrl = environment.apiUrl;

  constructor(private http: HttpClient) {}

  private getHeaders(): HttpHeaders {
    return new HttpHeaders({
      'Content-Type': 'application/json'
    });
  }

  // Pasien
  getPasien(): Observable<any> {
    return this.http.get(`${this.apiUrl}/pasien.php`, { headers: this.getHeaders() });
  }

  getPasienById(id: number): Observable<any> {
    return this.http.get(`${this.apiUrl}/pasien.php?id=${id}`, { headers: this.getHeaders() });
  }

  addPasien(pasien: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/pasien.php`, pasien, { headers: this.getHeaders() });
  }

  updatePasien(id: number, pasien: any): Observable<any> {
    return this.http.put(`${this.apiUrl}/pasien.php?id=${id}`, pasien, { headers: this.getHeaders() });
  }

  deletePasien(id: number): Observable<any> {
    return this.http.delete(`${this.apiUrl}/pasien.php?id=${id}`, { headers: this.getHeaders() });
  }

  // Penyakit
  getPenyakit(): Observable<any> {
    return this.http.get(`${this.apiUrl}/penyakit.php`, { headers: this.getHeaders() });
  }

  getPenyakitByPasienId(pasienId: number): Observable<any> {
    return this.http.get(`${this.apiUrl}/penyakit.php?pasien_id=${pasienId}`, { headers: this.getHeaders() });
  }

  addPenyakit(penyakit: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/penyakit.php`, penyakit, { headers: this.getHeaders() });
  }

  updatePenyakit(id: number, penyakit: any): Observable<any> {
    return this.http.put(`${this.apiUrl}/penyakit.php?id=${id}`, penyakit, { headers: this.getHeaders() });
  }

  deletePenyakit(id: number): Observable<any> {
    return this.http.delete(`${this.apiUrl}/penyakit.php?id=${id}`, { headers: this.getHeaders() });
  }

  // Obat
  getObat(): Observable<any> {
    return this.http.get(`${this.apiUrl}/obat.php`, { headers: this.getHeaders() });
  }

  getObatByPasienId(pasienId: number): Observable<any> {
    return this.http.get(`${this.apiUrl}/obat.php?pasien_id=${pasienId}`, { headers: this.getHeaders() });
  }

  addObat(obat: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/obat.php`, obat, { headers: this.getHeaders() });
  }

  updateObat(id: number, obat: any): Observable<any> {
    return this.http.put(`${this.apiUrl}/obat.php?id=${id}`, obat, { headers: this.getHeaders() });
  }

  deleteObat(id: number): Observable<any> {
    return this.http.delete(`${this.apiUrl}/obat.php?id=${id}`, { headers: this.getHeaders() });
  }
}

