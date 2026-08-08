<?php

namespace Database\Factories;

use App\Models\Certificate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Certificate>
 */
class CertificateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->randomElement([
            'PMP - Project Management Professional',
            'AWS Certified Solutions Architect',
            'CompTIA Security+',
            'Certified ScrumMaster (CSM)',
            'Cisco CCNA',
            'Microsoft Azure Fundamentals',
            'ITIL 4 Foundation',
            'Certified Ethical Hacker (CEH)',
            'Six Sigma Green Belt',
            'Google Data Analytics Professional',
            'Certified Information Systems Security Professional (CISSP)',
            'Oracle Certified Java Programmer',
        ]);

        return [
            'name' => $name,
            'offer_text' => fake()->randomElement(['Flat 20% Off', 'Limited Time Offer', 'Bundle & Save', null]),
            'short_description' => fake()->paragraph(3),
            'status' => true,
            'sort_order' => fake()->numberBetween(0, 100),
            'seo_title' => $name.' Certification',
            'seo_description' => fake()->sentence(15),
        ];
    }
}
