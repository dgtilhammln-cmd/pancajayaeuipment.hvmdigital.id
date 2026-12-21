<?php

namespace App\Console\Commands;

use App\Models\Service;
use Illuminate\Console\Command;

class SeedWorkshopAliases extends Command
{
    protected $signature = 'products:seed-workshop-aliases';
    protected $description = 'Auto-tag all products with Bahasa Bengkel search_aliases and 7 business_scenarios';

    public function handle(): int
    {
        $aliasGroups = [
            [['two-post-lift', '2-post'], 'lift 2 tiang, lift dua tiang, car lift 2 tiang, tiang angkat mobil, lift servis mobil, dongkrak tiang, lift gantung mobil, lift bengkel mobil, lift tanpa palang bawah, lift pakai palang bawah, lift hidrolik 2 tiang, lift mobil 2 tiang, car lift hidrolik, alat angkat mobil bengkel'],
            [['four-post-lift', '4-post'], 'lift 4 tiang, lift empat tiang, lift spooring, lift parkir mobil, lift jalur roda, lift beban berat, lift hidrolik 4 tiang, lift spooring 4 tiang, lift mobil 4 tiang'],
            [['scissor-lift', 'scissors-lift', 'mid-rise-lift'], 'lift gunting, lift x, lift pendek, lift tanam, lift tempel lantai, lift cepat ganti ban, lift spooring gunting, lift kolong pendek, lift cepat bengkel ban, lift x hidrolik, lift mobil tanam, lift mobil pendek'],
            [['vit-jack', 'center-jack'], 'dongkrak tengah lift, dongkrak jembatan spooring, dongkrak bantu 4 post, jack tengah'],
            [['single-post-lift', 'lift-cuci-mobil'], 'hidrolik cuci mobil, hidrolik 1 tiang, hidrolik tipe x, hidrolik tipe h, tiang cuci mobil, piston cuci mobil, dongkrak cuci kolong'],
            [['motorcycle-wash-lift', 'lift-cuci-motor'], 'hidrolik cuci motor, tiang cuci motor, piston cuci motor, dongkrak cuci motor'],
            [['motorcycle-lift', 'lift-perbaikan-sepeda-motor'], 'meja servis motor, bike lift, lift bengkel motor, meja hidrolik motor, meja bongkar motor'],
            [['high-pressure-cleaner'], 'mesin steam cuci mobil, jet cleaner, mesin semprot tekanan tinggi, pompa steam bengkel, sanchin tekanan tinggi, mesin cuci kolong, mesin cuci steam mobil, jet washer bengkel, pompa cuci tekanan tinggi'],
            [['snow-wash-tank'], 'tabung salju, tabung snow wash, tabung busa cuci mobil, tabung sabun cuci steam'],
            [['automatic-car-wash'], 'mesin cuci mobil otomatis, cuci mobil robot, cuci mobil touchless, cuci mobil terowongan'],
            [['spooring', 'wheel-alignment'], 'mesin spooring, alat spooring 3d, spooring kabel, spooring tanpa kabel, spooring wireless, mesin setel kaki kaki, alat lurusin setir, mesin setel roda, alat spooring mobil, alat luruskan roda, spooring kaki kaki, spooring heshbon'],
            [['camber-caster', 'cckg'], 'alat ukur camber, pengukur kemiringan roda, alat setel sudut ban, spooring manual'],
            [['chassis-road-simulator'], 'alat cek kaki kaki mobil, mesin goyang kaki kaki, mesin deteksi bunyi gluduk, alat tes sokbreker, simulator jalan rusak'],
            [['strut-spring-compressor'], 'alat buka per keong, alat pres per sokbreker, penjepit per mobil, alat ganti shock depan, treker per mobil'],
            [['wheel-balancing', 'wheel-balancer', 'finish-balance', 'mesin-balancing'], 'mesin balancing ban, alat balance roda, mesin penyeimbang velg, alat hilangin setir getar, mesin pasang timah ban, finish balance, mesin balancer roda, alat balancing velg, mesin balancing mobil, balancer ban'],
            [['tire-changer-for-motorcycle'], 'mesin buka ban motor, alat lepas ban tubeless motor, mesin congkel ban motor'],
            [['truck-tire-changer', 'tire-changer-truck'], 'mesin buka ban truk, alat ganti ban bus, mesin lepas ban fuso, buka ban alat berat'],
            [['tire-changer', 'pembuka-ban', 'ganti-ban-mobil'], 'mesin buka ban, mesin ganti ban mobil, mesin congkel ban, alat lepas ban tubeless, mesin buka ban tangan bantu, buka ban velg celong, alat buka ban mobil, mesin ganti ban, alat pasang ban, pembuka ban otomatis, mesin lepas ban'],
            [['nitrogen-generator', 'pompa-nitrogen'], 'mesin nitrogen, pompa nitrogen ban, alat isi angin nitrogen, mesin nitrogen mobil, mesin nitrogen truk bus'],
            [['digital-tire-inflator'], 'pompa angin digital, isi angin otomatis, pengukur tekanan ban digital, alat isi angin spbu'],
            [['tambal-ban', 'tire-repair', 'maruni'], 'alat press tambal ban dalam, alat tambal ban listrik, tambal ban tip top, tambal ban dingin, perlengkapan tambal tubeless, lem tambal ban maruni'],
            [['tire-spreader', 'bead-seater', 'bead-breakers', 'demounting-tool'], 'alat mekarin ban, bazoka ban, tembakan angin ban tubeless, alat tekan bibir ban, kunci congkel ban truk tubeless'],
            [['stempel-ban', 'tire-branding'], 'stempel ban, alat cap nomor ban, alat ketok kode ban armada truk'],
            [['dongkrak-buaya'], 'dongkrak buaya, dongkrak lantai panjang, dongkrak 3 ton, dongkrak 5 ton, dongkrak kolong'],
            [['transmision-jack', 'transmission-jack'], 'dongkrak transmisi, dongkrak persneling, dongkrak turunin girboks, dongkrak gardan'],
            [['engine-crane'], 'katrol mesin, crane angkat mesin, alat turunin mesin, derek mesin bengkel'],
            [['engine-stand'], 'dudukan mesin, meja bongkar mesin, penyangga mesin turun mesin, rakitan blok mesin'],
            [['engine-support'], 'penyangga mesin atas, gantungan mesin ganti mounting, palang penahan mesin'],
            [['hidrolis-press'], 'mesin press hidrolik, alat press bearing, alat press bushing kaki kaki, press laher'],
            [['part-washer'], 'bak cuci sparepart, meja cuci onderdil, tempat bersihin komponen mesin'],
            [['on-car-brake-lathe', 'bubut-disc-brake'], 'mesin bubut cakram tanpa lepas, bubut piringan rem langsung di mobil, alat ratain piringan rem getar, mesin bubut piringan rem, alat bubut cakram mobil'],
            [['brake-lathe-disc-drum'], 'mesin bubut cakram dan tromol, bubut piringan rem meja, bubut mangkok rem, bubut rem tromol, mesin perata cakram'],
            [['brake-fluid-exchanger'], 'alat kuras minyak rem, alat bleeding rem, alat buang angin rem, mesin ganti minyak rem'],
            [['atf-', 'atf-exchanger'], 'mesin kuras oli matic, alat kuras oli matic, alat flushing oli matic, mesin ganti oli transmisi otomatis, alat kuras matic, mesin flushing matic, alat ganti oli matic, mesin kuras oli transmisi, kuras oli atf, mesin servis matic'],
            [['oil-suction', 'oil-drain'], 'alat sedot oli, mesin vakum oli, tangki tampung oli bekas, penampung ganti oli, drainer oli, alat sedot oli bekas'],
            [['oil-dispenser', 'oil-pump'], 'pompa oli drum, dispenser oli angin, pompa oli engkol manual, alat tuang oli gardan transmisi'],
            [['grease-pump'], 'pompa gemuk, tembakan stempet, pompa stempet angin, alat lumasin kaki kaki truk'],
            [['lubricating-oil-system-cleaning'], 'mesin flushing ruang oli, alat kuras lumpur oli mesin, mesin cuci dalaman mesin, engine flush'],
            [['gas-analyzer', 'uji-emisi'], 'alat uji emisi mobil bensin, alat cek knalpot, alat tes gas buang, mesin uji emisi resmi, alat cek emisi, alat ukur emisi co hc, uji emisi bengkel'],
            [['diesel-smoke-opacity'], 'alat uji emisi diesel, alat ukur kepekatan asap solar, tes asap knalpot truk bus'],
            [['timing-light'], 'lampu timing, senter pengapian, alat setel delco, alat setel timing diesel'],
            [['diesel-pump-test-bench'], 'mesin tes bospom, alat kalibrasi bospom, meja tes pompa solar, alat servis injeksi diesel, mesin kalibrasi injektor diesel, alat tes nozzle solar, mesin tes pompa injeksi, kalibrasi bospom'],
            [['carbon-engine-cleaning'], 'alat gurah mesin diesel, alat bersihin kerak karbon solar, mesin carbon cleaner'],
            [['injector-cleaner'], 'mesin cuci injektor, alat kalibrasi injektor bensin, alat tes semprotan nosel, ultrasonic injektor, alat tes injektor, mesin pembersih injektor, alat bersihin nosel bensin, cleaner injektor'],
            [['engine-fuel-system-cleaning'], 'mesin infus injektor, alat kuras saluran bensin, mesin pembersih ruang bakar, throttle body cleaner'],
            [['engine-cooling-system-cleaning', 'radiator-cup-tester'], 'mesin kuras radiator, alat flushing air radiator, alat cek kebocoran radiator, alat tes tutup radiator'],
            [['engine-tune-up', 'ultrascope', 'battery-charger'], 'alat tune up mesin, osiloskop otomotif, alat cek sinyal sensor, cas aki bengkel, alat jumper aki tekor'],
            [['refrigerant-recycler'], 'mesin flushing ac mobil, mesin kuras freon, mesin isi freon otomatis, alat daur ulang freon, mesin servis ac mobil, alat kuras isi freon, mesin ac mobil otomatis, alat vacuum freon'],
            [['refrigerant-identifier'], 'alat cek keaslian freon, alat deteksi jenis freon, tes kualitas freon ac'],
            [['air-conditioner-inside-cleaning'], 'alat cuci evaporator tanpa bongkar dashboard, mesin fogging ac mobil, cuci ac dalam kabin'],
            [['leak-detector'], 'alat deteksi bocor freon, alat cari kebocoran pipa ac mobil'],
            [['oven-cat', 'double-blower-heshbon'], 'ruang oven cat mobil, spray booth, kamar cat mobil, bilik pengecatan bengkel'],
            [['infrared-lamp'], 'lampu pemanas cat, lampu pengering dempul, lampu oven portable, lampu pengering pernis'],
            [['body-frame-straightner', 'body-repair-kit'], 'alat tarik sasis mobil, alat tarik bodi penyok, dongkrak ketok magic, alat lurusin rangka mobil tabrakan, dongkrak dorong bodi'],
            [['spot-welding'], 'mesin las titik bodi mobil, alat tarik penyok bodi, dent puller, las ketok bodi mobil'],
            [['air-compressor', 'kompresor'], 'kompresor angin bengkel, kompresor tabung, kompresor piston, kompresor 3 phase, kompresor listrik, kompresor angin, mesin kompresor bengkel, kompresor angin mobil, tabung kompresor'],
            [['air-dryer'], 'alat pengering angin kompresor, filter air kompresor, penghilang embun udara'],
            [['air-hose-reel', 'energy-box'], 'gulungan selang angin gantung, rel selang kompresor, kotak listrik angin gantung bengkel, terminal gantung stall servis'],
            [['scanner-motorcycle'], 'scanner injeksi motor, alat reset ecu motor, alat cek kode error motor, scanner motor honda, alat diagnosa motor matic, scanner motor injeksi, alat diagnosa injeksi motor'],
            [['special-tools-', 'spesial-tools-'], 'kunci khusus bengkel motor, sst motor, treker magnet, treker cvt, kunci mahkota, kunci bengkel resmi honda yamaha suzuki, kunci sst bengkel motor, treker bengkel'],
            [['tools-trolley', 'hand-tools', 'peralatan-tangan'], 'troli perkakas, lemari kunci bengkel, kotak kunci dorong, kunci pas ring sok set, perkakas tangan montir'],
            [['trainer-otomotif', 'smk-otomotif'], 'alat peraga mesin smk, stand praktek otomotif, alat praktek tkr, alat praktek tbsm, paket pengadaan lab bengkel sekolah, pengadaan blk'],
        ];

        $scenarioRules = [
            'bengkel-ban-spooring'   => ['spooring', 'wheel-alignment', 'wheel-balancing', 'wheel-balancer', 'finish-balance', 'mesin-balancing', 'tire-changer', 'pembuka-ban', 'ganti-ban-mobil', 'nitrogen', 'scissor-lift', 'scissors-lift', 'mid-rise-lift', 'four-post-lift', 'strut-spring-compressor', 'chassis-road-simulator', 'tambal-ban', 'tire-repair', 'maruni', 'tire-spreader', 'bead-seater', 'bead-breakers', 'camber-caster', 'digital-tire-inflator'],
            'usaha-cuci-mobil-motor' => ['single-post-lift', 'lift-cuci-mobil', 'motorcycle-wash-lift', 'lift-cuci-motor', 'high-pressure-cleaner', 'snow-wash-tank', 'automatic-car-wash', 'air-compressor', 'kompresor'],
            'servis-berkala-matic'   => ['two-post-lift', 'atf-', 'atf-exchanger', 'oil-suction', 'oil-drain', 'oil-dispenser', 'oil-pump', 'brake-lathe', 'on-car-brake-lathe', 'bubut-disc-brake', 'brake-fluid-exchanger', 'injector-cleaner', 'engine-fuel-system-cleaning', 'refrigerant-recycler', 'gas-analyzer', 'uji-emisi', 'engine-cooling-system-cleaning', 'lubricating-oil-system-cleaning'],
            'bengkel-truk-diesel'    => ['truck-tire-changer', 'tire-changer-truck', 'fs8000', 'diesel-pump-test-bench', 'diesel-smoke-opacity', 'grease-pump', 'dongkrak-buaya', 'stempel-ban', 'tire-branding', 'carbon-engine-cleaning'],
            'body-repair-oven-cat'   => ['oven-cat', 'double-blower-heshbon', 'infrared-lamp', 'spot-welding', 'body-frame-straightner', 'body-repair-kit', 'air-dryer', 'air-compressor', 'kompresor'],
            'bengkel-sepeda-motor'   => ['motorcycle-lift', 'lift-perbaikan-sepeda-motor', 'motorcycle-wash-lift', 'lift-cuci-motor', 'tire-changer-for-motorcycle', 'scanner-motorcycle', 'special-tools-', 'spesial-tools-'],
            'pengadaan-smk-blk'      => ['trainer-otomotif', 'smk-otomotif', 'hand-tools', 'peralatan-tangan', 'tools-trolley', 'timing-light', 'engine-tune-up', 'ultrascope', 'two-post-lift', 'motorcycle-lift', 'lift-perbaikan-sepeda-motor'],
        ];

        $services = Service::all();
        $updated = 0;

        foreach ($services as $service) {
            $haystack = strtolower($service->slug . ' ' . $service->name);

            $aliases = [];
            if (!empty($service->search_aliases)) {
                foreach (explode(',', $service->search_aliases) as $existing) {
                    $t = trim($existing);
                    if ($t !== '') $aliases[] = $t;
                }
            }

            foreach ($aliasGroups as [$patterns, $aliasStr]) {
                $matched = false;
                foreach ($patterns as $pat) {
                    if (str_contains($haystack, $pat)) {
                        $matched = true;
                        break;
                    }
                }
                if ($matched) {
                    foreach (explode(',', $aliasStr) as $a) {
                        $t = trim($a);
                        if ($t !== '') $aliases[] = $t;
                    }
                }
            }

            $aliases = array_values(array_unique($aliases));

            $scenarios = is_array($service->business_scenarios) ? $service->business_scenarios : [];
            foreach ($scenarioRules as $scenarioSlug => $patterns) {
                foreach ($patterns as $pat) {
                    if (str_contains($haystack, $pat)) {
                        $scenarios[] = $scenarioSlug;
                        break;
                    }
                }
            }
            $scenarios = array_values(array_unique($scenarios));

            $service->search_aliases = !empty($aliases) ? implode(', ', $aliases) : null;
            $service->business_scenarios = !empty($scenarios) ? $scenarios : null;
            $service->saveQuietly();
            $updated++;
        }

        $this->info("Tagged {$updated} products with workshop aliases and business scenarios.");
        return self::SUCCESS;
    }
}
