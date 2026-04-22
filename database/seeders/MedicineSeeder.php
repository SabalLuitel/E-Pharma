<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MedicineSeeder extends Seeder
{
    public function run()
    {
        $medicines = [
            [
                'name' => 'Paracetamol 500mg',
                'dose' => '500',
                'img' => 'medicines/paracetamol.png',
                'description' => 'Used for relief of mild to moderate pain and fever. Commonly prescribed for headaches, muscle aches, arthritis, backache, toothaches, colds, and fevers.',
                'quantity' => '200',
                'unitprice' => '15',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Amoxicillin 250mg',
                'dose' => '250',
                'img' => 'medicines/amoxicillin.png',
                'description' => 'A penicillin-type antibiotic used to treat a wide variety of bacterial infections including infections of the ear, nose, throat, skin, and urinary tract.',
                'quantity' => '150',
                'unitprice' => '45',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Cetirizine 10mg',
                'dose' => '10',
                'img' => 'medicines/cetirizine.png',
                'description' => 'An antihistamine used to relieve allergy symptoms such as watery eyes, runny nose, itching, and sneezing. Also used for hives and skin rashes.',
                'quantity' => '300',
                'unitprice' => '12',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Omeprazole 20mg',
                'dose' => '20',
                'img' => 'medicines/omeprazole.png',
                'description' => 'A proton pump inhibitor used to treat gastroesophageal reflux disease (GERD), stomach ulcers, and other conditions involving excess stomach acid.',
                'quantity' => '180',
                'unitprice' => '35',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Metformin 500mg',
                'dose' => '500',
                'img' => 'medicines/metformin.png',
                'description' => 'An oral diabetes medicine that helps control blood sugar levels. Used together with diet and exercise to improve blood sugar control in adults with type 2 diabetes.',
                'quantity' => '250',
                'unitprice' => '25',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Ibuprofen 400mg',
                'dose' => '400',
                'img' => 'medicines/ibuprofen.png',
                'description' => 'A nonsteroidal anti-inflammatory drug (NSAID) used for treating pain, fever, and inflammation. Effective for headaches, dental pain, menstrual cramps, and arthritis.',
                'quantity' => '220',
                'unitprice' => '20',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Azithromycin 500mg',
                'dose' => '500',
                'img' => 'medicines/azithromycin.png',
                'description' => 'A macrolide antibiotic used to treat various types of infections caused by bacteria, including respiratory infections, skin infections, ear infections, and sexually transmitted diseases.',
                'quantity' => '100',
                'unitprice' => '80',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Amlodipine 5mg',
                'dose' => '5',
                'img' => 'medicines/amlodipine.png',
                'description' => 'A calcium channel blocker used to treat high blood pressure and coronary artery disease. Helps relax blood vessels so blood can flow more easily.',
                'quantity' => '160',
                'unitprice' => '30',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pantoprazole 40mg',
                'dose' => '40',
                'img' => 'medicines/pantoprazole.png',
                'description' => 'A proton pump inhibitor prescribed for treating erosive esophagitis and conditions where the stomach produces too much acid, such as Zollinger-Ellison syndrome.',
                'quantity' => '140',
                'unitprice' => '40',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Vitamin C 500mg',
                'dose' => '500',
                'img' => 'medicines/vitaminc.png',
                'description' => 'A dietary supplement used to prevent and treat vitamin C deficiency. Supports immune system function, skin health, and acts as an antioxidant.',
                'quantity' => '500',
                'unitprice' => '10',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Losartan 50mg',
                'dose' => '50',
                'img' => 'medicines/losartan.png',
                'description' => 'An angiotensin II receptor blocker used to treat high blood pressure, protect the kidneys from damage due to diabetes, and lower the risk of strokes.',
                'quantity' => '130',
                'unitprice' => '55',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Salbutamol Inhaler',
                'dose' => '100',
                'img' => 'medicines/salbutamol.png',
                'description' => 'A bronchodilator that relaxes muscles in the airways and increases air flow to the lungs. Used to treat or prevent bronchospasm in people with asthma or COPD.',
                'quantity' => '80',
                'unitprice' => '150',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('medicines')->insert($medicines);
    }
}
