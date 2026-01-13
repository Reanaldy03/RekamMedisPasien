import { Injectable } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../environments/environment';
import { ApiResponse } from './rumah-sakit.service';

export interface Dokter {
    id: number;
    rumah_sakit_id: number;
    nip?: string;
    sip: string;
    nama: string;
    spesialisasi: string;
    sub_spesialisasi?: string;
    no_telp?: string;
    email?: string;
    alamat?: string;
    tanggal_lahir?: string;
    jenis_kelamin?: 'L' | 'P';
    pendidikan?: string;
    tahun_lulus?: number;
    foto?: string;
    tarif_konsultasi?: number;
    status?: 'aktif' | 'non-aktif' | 'cuti';
    // From join
    nama_rumah_sakit?: string;
    kota_rumah_sakit?: string;
    alamat_rumah_sakit?: string;
    created_at?: string;
    updated_at?: string;
}

@Injectable({
    providedIn: 'root'
})
export class DokterService {
    private apiUrl = `${environment.apiUrl}/dokter.php`;

    constructor(private http: HttpClient) { }

    getAll(search?: string, rumahSakitId?: number, spesialisasi?: string): Observable<ApiResponse<Dokter[]>> {
        let params = new HttpParams();
        if (search) params = params.set('search', search);
        if (rumahSakitId) params = params.set('rumah_sakit_id', rumahSakitId.toString());
        if (spesialisasi) params = params.set('spesialisasi', spesialisasi);
        return this.http.get<ApiResponse<Dokter[]>>(this.apiUrl, { params });
    }

    getById(id: number): Observable<ApiResponse<Dokter>> {
        return this.http.get<ApiResponse<Dokter>>(`${this.apiUrl}?id=${id}`);
    }

    create(data: Partial<Dokter>): Observable<ApiResponse<any>> {
        return this.http.post<ApiResponse<any>>(this.apiUrl, data);
    }

    update(id: number, data: Partial<Dokter>): Observable<ApiResponse<any>> {
        return this.http.put<ApiResponse<any>>(`${this.apiUrl}?id=${id}`, data);
    }

    delete(id: number): Observable<ApiResponse<any>> {
        return this.http.delete<ApiResponse<any>>(`${this.apiUrl}?id=${id}`);
    }
}
