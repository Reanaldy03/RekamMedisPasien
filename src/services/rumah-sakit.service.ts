import { Injectable } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../environments/environment';

export interface ApiResponse<T> {
    success: boolean;
    message: string;
    data?: T;
}

export interface RumahSakit {
    id: number;
    kode_rs: string;
    nama: string;
    alamat: string;
    kota?: string;
    provinsi?: string;
    no_telp?: string;
    email?: string;
    tipe?: 'A' | 'B' | 'C' | 'D';
    akreditasi?: string;
    jumlah_tempat_tidur?: number;
    website?: string;
    created_at?: string;
    updated_at?: string;
}

@Injectable({
    providedIn: 'root'
})
export class RumahSakitService {
    private apiUrl = `${environment.apiUrl}/rumah_sakit.php`;

    constructor(private http: HttpClient) { }

    getAll(search?: string): Observable<ApiResponse<RumahSakit[]>> {
        let params = new HttpParams();
        if (search) {
            params = params.set('search', search);
        }
        return this.http.get<ApiResponse<RumahSakit[]>>(this.apiUrl, { params });
    }

    getById(id: number): Observable<ApiResponse<RumahSakit>> {
        return this.http.get<ApiResponse<RumahSakit>>(`${this.apiUrl}?id=${id}`);
    }

    create(data: Partial<RumahSakit>): Observable<ApiResponse<any>> {
        return this.http.post<ApiResponse<any>>(this.apiUrl, data);
    }

    update(id: number, data: Partial<RumahSakit>): Observable<ApiResponse<any>> {
        return this.http.put<ApiResponse<any>>(`${this.apiUrl}?id=${id}`, data);
    }

    delete(id: number): Observable<ApiResponse<any>> {
        return this.http.delete<ApiResponse<any>>(`${this.apiUrl}?id=${id}`);
    }
}
