<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EducationsFixture
 */
class EducationsFixture extends TestFixture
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
                'school_name' => 'Lorem ipsum dolor sit amet',
                'school_address' => 'Lorem ipsum dolor sit amet',
                'graduation_year' => 'Lorem ipsum dolor sit amet',
                'diploma_number' => 'Lorem ipsum dolor sit amet',
                'proof' => 'Lorem ipsum dolor sit amet',
                'student_id' => 1,
            ],
        ];
        parent::init();
    }
}
