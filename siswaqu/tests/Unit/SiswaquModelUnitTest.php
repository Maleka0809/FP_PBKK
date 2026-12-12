<?php

namespace Tests\Unit;

use App\Models\Nilai;
use App\Models\User;
use PHPUnit\Framework\TestCase;

class SiswaquModelUnitTest extends TestCase
{
    public function test_user_role_helpers_work_accurately(): void
    {
        $admin = new User(['role' => 'admin']);
        $guru = new User(['role' => 'guru']);
        $siswa = new User(['role' => 'siswa']);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isGuru());
        $this->assertTrue($admin->hasRole('admin', 'guru'));

        $this->assertTrue($guru->isGuru());
        $this->assertFalse($guru->isSiswa());

        $this->assertTrue($siswa->isSiswa());
        $this->assertFalse($siswa->isAdmin());
    }

    public function test_nilai_formatting_and_predikat_calculation(): void
    {
        $nilaiA = new Nilai(['nilai' => 90]);
        $this->assertSame('90', $nilaiA->nilai_formatted);
        $this->assertSame('A', $nilaiA->predikat);

        $nilaiDecimal = new Nilai(['nilai' => 78.5]);
        $this->assertSame('78.5', $nilaiDecimal->nilai_formatted);
        $this->assertSame('B', $nilaiDecimal->predikat);

        $nilaiC = new Nilai(['nilai' => 65]);
        $this->assertSame('C', $nilaiC->predikat);

        $nilaiD = new Nilai(['nilai' => 55]);
        $this->assertSame('D', $nilaiD->predikat);

        $nilaiE = new Nilai(['nilai' => 40]);
        $this->assertSame('E', $nilaiE->predikat);
    }
}
