<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Meeting Room A',
                'code' => 'ROOM-A-001',
                'location' => 'Gedung Utama',
                'floor' => 'Lantai 1',
                'capacity' => 10,
                'facilities' => 'Proyektor, Whiteboard, AC, WiFi',
                'description' => 'Ruang meeting standar dengan kapasitas 10 orang, cocok untuk meeting tim atau presentasi kecil.',
                'status' => 'available',
            ],
            [
                'name' => 'Meeting Room B',
                'code' => 'ROOM-B-002',
                'location' => 'Gedung Utama',
                'floor' => 'Lantai 2',
                'capacity' => 15,
                'facilities' => 'Proyektor, Whiteboard, AC, Sound System, WiFi',
                'description' => 'Ruang meeting dengan kapasitas lebih besar, dilengkapi sound system untuk presentasi atau training.',
                'status' => 'booked',
            ],
            [
                'name' => 'Conference Room',
                'code' => 'CONF-001',
                'location' => 'Gedung Utama',
                'floor' => 'Lantai 3',
                'capacity' => 30,
                'facilities' => 'Proyektor, Video Conference, Whiteboard Digital, AC, Sound System, WiFi',
                'description' => 'Ruang konferensi besar dengan fasilitas lengkap untuk meeting penting, seminar, atau workshop.',
                'status' => 'available',
            ],
            [
                'name' => 'Executive Room',
                'code' => 'EXEC-001',
                'location' => 'Gedung Utama',
                'floor' => 'Lantai 4',
                'capacity' => 8,
                'facilities' => 'Smart TV 65", Whiteboard Digital, AC, Mini Bar, WiFi',
                'description' => 'Ruang eksekutif mewah untuk meeting board of directors atau klien VIP.',
                'status' => 'available',
            ],
            [
                'name' => 'Training Room',
                'code' => 'TRAIN-001',
                'location' => 'Gedung B',
                'floor' => 'Lantai 2',
                'capacity' => 25,
                'facilities' => 'Proyektor, Audio System, Whiteboard, AC, WiFi, Meja Training',
                'description' => 'Ruang training dengan layout flexible, cocok untuk pelatihan karyawan atau workshop.',
                'status' => 'maintenance',
            ],
            [
                'name' => 'Discussion Room',
                'code' => 'DISC-001',
                'location' => 'Gedung B',
                'floor' => 'Lantai 1',
                'capacity' => 6,
                'facilities' => 'Whiteboard, AC, WiFi, TV 43"',
                'description' => 'Ruang diskusi kecil untuk brainstorming atau meeting informal.',
                'status' => 'available',
            ],
            [
                'name' => 'Boardroom',
                'code' => 'BOARD-001',
                'location' => 'Gedung Utama',
                'floor' => 'Lantai 5',
                'capacity' => 12,
                'facilities' => 'Smart TV 75", Video Conference Premium, Whiteboard Digital, AC, Sound System, Mini Pantry, WiFi',
                'description' => 'Ruang rapat direksi dengan fasilitas premium dan interior mewah.',
                'status' => 'available',
            ],
            [
                'name' => 'Creative Hub',
                'code' => 'HUB-001',
                'location' => 'Gedung B',
                'floor' => 'Lantai 3',
                'capacity' => 20,
                'facilities' => 'Proyektor, Whiteboard Besar, Bean Bags, Standing Desk, AC, WiFi',
                'description' => 'Ruang kreatif dengan konsep modern untuk brainstorming dan ideation session.',
                'status' => 'available',
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
