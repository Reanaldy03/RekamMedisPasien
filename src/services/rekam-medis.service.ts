import { Injectable } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../environments/environment';
import { ApiResponse } from './rumah-sakit.service';

export interface ResepObat {
    id: number;
    rekam_medis_id: number;
    obat_id: number;
    jumlah: number;
    dosis: string;
    frekuensi: string;
    waktu_konsumsi?: string;
    durasi?: string;
    aturan_pakai?: string;
    catatan?: string;
    harga_satuan?: number;
    total_harga?: number;
    // From join
    nama_obat?: string;
    jenis_obat?: string;
    kategori_obat?: string;
}

export interface RekamMedis {
    id: number;
    no_rekam_medis: string;
    pasien_id: number;
    dokter_id: number;
    rumah_sakit_id: number;
    penyakit_id?: number;
    tanggal_kunjungan: string;
    keluhan_utama: string;
    anamnesis?: string;
    pemeriksaan_fisik?: string;
    tekanan_darah?: string;
    suhu_tubuh?: number;
    nadi?: number;
    pernapasan?: number;
    tinggi_badan?: number;
    berat_badan?: number;
    diagnosa: string;
    diagnosa_sekunder?: string;
    tindakan?: string;
    pemeriksaan_penunjang?: string;
    catatan_dokter?: string;
    status_kunjungan?: 'Rawat Jalan' | 'Rawat Inap' | 'IGD' | 'Rujukan';
    status_pulang?: 'Sembuh' | 'Membaik' | 'Belum Sembuh' | 'Meninggal' | 'Rujuk';
    biaya_pemeriksaan?: number;
    // From joins
    no_rm?: string;
    nama_pasien?: string;
    tanggal_lahir?: string;
    jk_pasien?: string;
    alamat_pasien?: string;
    telp_pasien?: string;
    golongan_darah?: string;
    alergi?: string;
    nama_dokter?: string;
    spesialisasi?: string;
    sip?: string;
    telp_dokter?: string;
    nama_rumah_sakit?: string;
    alamat_rs?: string;
    kota_rs?: string;
    telp_rs?: string;
    kode_icd?: string;
    nama_penyakit?: string;
    deskripsi_penyakit?: string;
    resep_obat?: ResepObat[];
    created_at?: string;
    updated_at?: string;
}

@Injectable({
    providedIn: 'root'
})
export class RekamMedisService {
    private apiUrl = `${environment.apiUrl}/rekam_medis.php`;

    constructor(private http: HttpClient) { }

    getAll(
        search?: string,
        pasienId?: number,
        dokterId?: number,
        rumahSakitId?: number,
        tanggalDari?: string,
        tanggalSampai?: string
    ): Observable<ApiResponse<RekamMedis[]>> {
        let params = new HttpParams();
        if (search) params = params.set('search', search);
        if (pasienId) params = params.set('pasien_id', pasienId.toString());
        if (dokterId) params = params.set('dokter_id', dokterId.toString());
        if (rumahSakitId) params = params.set('rumah_sakit_id', rumahSakitId.toString());
        if (tanggalDari) params = params.set('tanggal_dari', tanggalDari);
        if (tanggalSampai) params = params.set('tanggal_sampai', tanggalSampai);
        return this.http.get<ApiResponse<RekamMedis[]>>(this.apiUrl, { params });
    }

    getById(id: number): Observable<ApiResponse<RekamMedis>> {
        return this.http.get<ApiResponse<RekamMedis>>(`${this.apiUrl}?id=${id}`);
    }

    create(data: Partial<RekamMedis>): Observable<ApiResponse<any>> {
        return this.http.post<ApiResponse<any>>(this.apiUrl, data);
    }

    update(id: number, data: Partial<RekamMedis>): Observable<ApiResponse<any>> {
        return this.http.put<ApiResponse<any>>(`${this.apiUrl}?id=${id}`, data);
    }

    delete(id: number): Observable<ApiResponse<any>> {
        return this.http.delete<ApiResponse<any>>(`${this.apiUrl}?id=${id}`);
    }
}
