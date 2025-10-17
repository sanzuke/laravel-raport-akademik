<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Score;

class RaportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // inside RaportSeeder.php (abbreviated)
        $student = Student::create([
            'id'=>1,'nis'=>'242501017','name'=>'Fradysya Azzahra Rinjani','kelas'=>'1','semester'=>'Genap','tahun_ajaran'=>'2024/2025'
        ]);

        $ibadah = Subject::create(['name'=>'Ibadah Skill']);
        $sholat = $ibadah->items()->create(['title'=>'Sholat']);
        Score::create(['student_id'=>$student->id,'subject_item_id'=>$sholat->id,'aspect'=>null,'value'=>92]);

        // Hafalan Surat -> Al-Asr (Tajwid 75, Tahsin 92, Makhorijul 75, Penerapan 92)
        $hafalan = Subject::create(['name'=>'Hafalan Surat']);
        $alAsr = $hafalan->items()->create(['title'=>'Q.S Al-Asr']);
        Score::create(['student_id'=>$student->id,'subject_item_id'=>$alAsr->id,'aspect'=>'Tajwid','value'=>75]);
        Score::create(['student_id'=>$student->id,'subject_item_id'=>$alAsr->id,'aspect'=>'Tahsin','value'=>92]);
        Score::create(['student_id'=>$student->id,'subject_item_id'=>$alAsr->id,'aspect'=>'Makhorijul','value'=>75]);
        Score::create(['student_id'=>$student->id,'subject_item_id'=>$alAsr->id,'aspect'=>'Penerapan','value'=>92]);

        // Lanjutkan untuk semua item yang ada di file... (gunakan dokumen sebagai acuan). 

    }
}
