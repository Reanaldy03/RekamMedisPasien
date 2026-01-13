import { Injectable } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../environments/environment';
import { ApiResponse } from './rumah-sakit.service';

export interface Obat {
    id: number;
    kode_obat: string;
    nama_obat: string;
    nama_generik?: string;
    jenis: 'Tablet' | 'Kapsul' | 'Sirup' | 'Injeksi' | 'Salep' | 'Tetes' | 'Lainnya';
    kategori?: string;
    produsen?: string;
    satuan?: string;
    harga_satuan?: number;
    stok?: number;
    stok_minimum?: number;
    tanggal_kadaluarsa?: string;
    deskripsi?: string;
    efek_samping?: string;
    kontraindikasi?: string;
    created_at?: string;
    updated_at?: string;
}

@Injectable({
    providedIn: 'root'
})
export class ObatService {
    private apiUrl = `${environment.apiUrl}/obat.php`;

    constructor(private http: HttpClient) { }

    getAll(search?: string, jenis?: string, kategori?: string, lowStock?: boolean): Observable<ApiResponse<Obat[]>> {
        let params = new HttpParams();
        if (search) params = params.set('search', search);
        if (jenis) params = params.set('jenis', jenis);
        if (kategori) params = params.set('kategori', kategori);
        if (lowStock) params = params.set('low_stock', 'true');
        return this.http.get<ApiResponse<Obat[]>>(this.apiUrl, { params });
    }

    getById(id: number): Observable<ApiResponse<Obat>> {
        return this.http.get<ApiResponse<Obat>>(`${this.apiUrl}?id=${id}`);
    }

    create(data: Partial<Obat>): Observable<ApiResponse<any>> {
        return this.http.post<ApiResponse<any>>(this.apiUrl, data);
    }

    update(id: number, data: Partial<Obat>): Observable<ApiResponse<any>> {
        return this.http.put<ApiResponse<any>>(`${this.apiUrl}?id=${id}`, data);
    }

    delete(id: number): Observable<ApiResponse<any>> {
        return this.http.delete<ApiResponse<any>>(`${this.apiUrl}?id=${id}`);
    }
}
