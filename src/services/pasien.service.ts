import { Injectable } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../environments/environment';
import { ApiResponse } from './rumah-sakit.service';

export interface Pasien {
    id: number;
    no_rm: string;
    nik?: string;
    nama: string;
    tanggal_lahir: string;
    tempat_lahir?: string;
    jenis_kelamin: 'L' | 'P';
    golongan_darah?: 'A' | 'B' | 'AB' | 'O' | 'Tidak Tahu';
    rhesus?: '+' | '-' | 'Tidak Tahu';
    alamat: string;
    kota?: string;
    provinsi?: string;
    no_telp?: string;
    email?: string;
    pekerjaan?: string;
    pendidikan?: string;
    status_perkawinan?: 'Belum Kawin' | 'Kawin' | 'Cerai Hidup' | 'Cerai Mati';
    nama_kontak_darurat?: string;
    hubungan_kontak_darurat?: string;
    no_telp_kontak_darurat?: string;
    alergi?: string;
    riwayat_penyakit_keluarga?: string;
    created_at?: string;
    updated_at?: string;
}

@Injectable({
    providedIn: 'root'
})
export class PasienService {
    private apiUrl = `${environment.apiUrl}/pasien.php`;

    constructor(private http: HttpClient) { }

    getAll(search?: string): Observable<ApiResponse<Pasien[]>> {
        let params = new HttpParams();
        if (search) params = params.set('search', search);
        return this.http.get<ApiResponse<Pasien[]>>(this.apiUrl, { params });
    }

    getById(id: number): Observable<ApiResponse<Pasien>> {
        return this.http.get<ApiResponse<Pasien>>(`${this.apiUrl}?id=${id}`);
    }

    create(data: Partial<Pasien>): Observable<ApiResponse<any>> {
        return this.http.post<ApiResponse<any>>(this.apiUrl, data);
    }

    update(id: number, data: Partial<Pasien>): Observable<ApiResponse<any>> {
        return this.http.put<ApiResponse<any>>(`${this.apiUrl}?id=${id}`, data);
    }

    delete(id: number): Observable<ApiResponse<any>> {
        return this.http.delete<ApiResponse<any>>(`${this.apiUrl}?id=${id}`);
    }
}
