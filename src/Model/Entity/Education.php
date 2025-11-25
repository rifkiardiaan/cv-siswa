<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Education Entity
 *
 * @property int $id
 * @property string $school_name
 * @property string $school_address
 * @property string $graduation_year
 * @property string $diploma_number
 * @property string|null $proof
 * @property int $student_id
 *
 * @property \App\Model\Entity\Student $student
 */
class Education extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'school_name' => true,
        'school_address' => true,
        'graduation_year' => true,
        'diploma_number' => true,
        'proof' => true,
        'student_id' => true,
        'student' => true,
    ];
}
