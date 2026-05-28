import React from 'react';
import { Head, router } from '@inertiajs/react';
import SuperAdminLayout from '@/Layouts/SuperAdminLayout';

export default function ManajemenBidang({ dataBidang }) {
    
    // Fungsi hapus menggunakan method DELETE bawaan Inertia router
    const hapusBidang = (id, nama) => {
        if (confirm(`Apakah Anda yakin ingin menghapus bidang "${nama}"?`)) {
            router.delete(route('super-admin.bidang.hapus', id));
        }
    };

    return (
        <SuperAdminLayout title="Manajemen Rumpun Bidang">
            <Head title="Manajemen Bidang - Super Admin" />

            <div className="ios-card p-6">
                <div className="flex justify-between items-center mb-6">
                    <h2 className="text-xl font-bold text-gray-800">Daftar Divisi Internal</h2>
                    <button className="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow-md transition duration-300 ease-in-out">
                        + Tambah Bidang
                    </button>
                </div>

                <div className="overflow-x-auto">
                    <table className="min-w-full text-left border-collapse">
                        <thead className="bg-slate-50">
                            <tr>
                                <th className="px-4 py-3 text-slate-700 font-semibold text-sm">ID</th>
                                <th className="px-4 py-3 text-slate-700 font-semibold text-sm">Nama Bidang</th>
                                <th className="px-4 py-3 text-slate-700 font-semibold text-sm text-center">Jumlah Aduan Tertaut</th>
                                <th className="px-4 py-3 text-slate-700 font-semibold text-sm text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {dataBidang.map((bidang, index) => (
                                <tr key={bidang.id} className="border-b border-gray-200 hover:bg-gray-50">
                                    <td className="px-4 py-2 text-sm text-gray-700">{index + 1}</td>
                                    <td className="px-4 py-2 font-medium text-gray-800">{bidang.nama_bidang}</td>
                                    <td className="px-4 py-2 text-center">
                                        <span className="bg-blue-50 text-blue-700 py-0.5 px-2 rounded-full text-xs font-medium">{bidang.laporans_count}</span>
                                    </td>
                                    <td className="border px-4 py-2 text-center space-x-2">
                                        <button className="text-sm bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md font-medium transition duration-300 ease-in-out">Edit</button>
                                        <button onClick={() => hapusBidang(bidang.id, bidang.nama_bidang)} className="text-sm bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md font-medium transition duration-300 ease-in-out">Hapus</button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </SuperAdminLayout>
    );
}
