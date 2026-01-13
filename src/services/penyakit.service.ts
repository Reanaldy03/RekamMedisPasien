import { Injectable } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../environments/environment';
import { ApiResponse } from './rumah-sakit.service';

export interface Penyakit {
    id: number;
    kode_icd: string;
    nama_penyakit: string;
    kategori?: string;
    deskripsi?: string;
    gejala_umum?: string;
    penanganan_umum?: string;
    created_at?: string;
    updated_at?: string;
}

@Injectable({
    providedIn: 'root'
})
export class PenyakitService {
    private apiUrl = `${environment.apiUrl}/penyakit.php`;

    constructor(private http: HttpClient) { }

    getAll(search?: string, kategori?: string): Observable<ApiResponse<Penyakit[]>> {
        let params = new HttpParams();
        if (search) params = params.set('search', search);
        if (kategori) params = params.set('kategori', kategori);
        return this.http.get<ApiResponse<Penyakit[]>>(this.apiUrl, { params });
    }

    getById(id: number): Observable<ApiResponse<Penyakit>> {
        return this.http.get<ApiResponse<Penyakit>>(`${this.apiUrl}?id=${id}`);
    }

    create(data: Partial<Penyakit>): Observable<ApiResponse<any>> {
        return this.http.post<ApiResponse<any>>(this.apiUrl, data);
    }

    update(id: number, data: Partial<Penyakit>): Observable<ApiResponse<any>> {
        return this.http.put<ApiResponse<any>>(`${this.apiUrl}?id=${id}`, data);
    }

    delete(id: number): Observable<ApiResponse<any>> {
        return this.http.delete<ApiResponse<any>>(`${this.apiUrl}?id=${id}`);
    }
}
