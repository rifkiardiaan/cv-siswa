<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CertificatesFixture
 */
class CertificatesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'file' => 'Lorem ipsum dolor sit amet',
                'student_id' => 1,
            ],
        ];
        parent::init();
    }
}
