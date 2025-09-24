<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $productNames = [
            'Aplikasi Manajemen Inventory',
            'Sistem POS (Point of Sale)',
            'Website Company Profile',
            'Aplikasi Mobile E-commerce',
            'Sistem HRD dan Payroll',
            'Platform Learning Management',
            'Aplikasi Booking Online',
            'Dashboard Analytics',
            'Sistem CRM Customer',
            'Aplikasi Monitoring IoT',
            'Website Portal Berita',
            'Aplikasi Delivery Food',
            'Sistem Warehouse Management',
            'Platform Marketplace',
            'Aplikasi Event Management',
            'Sistem Accounting & Finance',
            'Website Portfolio Digital',
            'Aplikasi Chat & Messaging',
            'Platform Video Streaming',
            'Sistem Document Management'
        ];

        $descriptions = [
            'Solusi lengkap untuk mengelola stok dan inventory dengan fitur real-time monitoring, laporan detail, dan notifikasi otomatis.',
            'Sistem point of sale modern dengan fitur kasir, manajemen produk, laporan penjualan, dan integrasi payment gateway.',
            'Website company profile profesional dengan design responsive, SEO friendly, dan admin panel yang mudah digunakan.',
            'Aplikasi mobile e-commerce dengan fitur shopping cart, payment integration, push notification, dan user management.',
            'Sistem HRD terintegrasi untuk mengelola karyawan, absensi, payroll, dan performance evaluation secara digital.',
            'Platform pembelajaran online dengan fitur kelas virtual, quiz, assignment, dan progress tracking untuk siswa.',
            'Aplikasi booking online untuk berbagai layanan dengan fitur calendar, payment, notification, dan customer management.',
            'Dashboard analytics dengan visualisasi data interaktif, real-time reporting, dan export ke berbagai format.',
            'Sistem CRM untuk mengelola customer relationship, sales pipeline, dan marketing automation secara efektif.',
            'Aplikasi monitoring IoT devices dengan real-time data visualization, alert system, dan remote control features.'
        ];

        $webLinks = [
            'https://demo.inventory-app.com',
            'https://pos-system-demo.com',
            'https://company-profile-demo.com',
            'https://ecommerce-mobile-demo.com',
            'https://hrd-system-demo.com',
            'https://lms-platform-demo.com',
            'https://booking-app-demo.com',
            'https://analytics-dashboard-demo.com',
            'https://crm-system-demo.com',
            'https://iot-monitoring-demo.com'
        ];

        return [
            'title' => $this->faker->randomElement($productNames),
            'description' => $this->faker->randomElement($descriptions),
            'image' => null, // Default kosong, bisa diisi dengan state
            'links' => $this->faker->optional(0.7)->randomElement($webLinks), // 70% chance ada link
            'published' => $this->faker->boolean(60), // 60% chance published
            'created_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'updated_at' => now(),
        ];
    }

    /**
     * State untuk product yang sudah published
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'published' => true,
        ]);
    }

    /**
     * State untuk product draft
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'published' => false,
        ]);
    }

    /**
     * State untuk product dengan gambar
     */
    public function withImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'image' => 'products/product-' . $this->faker->uuid() . '.jpg',
        ]);
    }

    /**
     * State untuk product dengan link
     */
    public function withLink(): static
    {
        $domains = [
            'demo-product.com',
            'app-showcase.com', 
            'product-demo.co.id',
            'live-preview.com',
            'showcase-app.com'
        ];

        return $this->state(fn (array $attributes) => [
            'links' => 'https://' . $this->faker->randomElement($domains) . '/' . $this->faker->slug(),
        ]);
    }

    /**
     * State untuk product mobile app
     */
    public function mobileApp(): static
    {
        $mobileApps = [
            'Aplikasi Mobile E-commerce',
            'Aplikasi Delivery Food',
            'Aplikasi Booking Online',
            'Aplikasi Chat & Messaging',
            'Aplikasi Event Management'
        ];

        $mobileDescriptions = [
            'Aplikasi mobile native dengan UI/UX modern, performance optimal, dan fitur-fitur terdepan.',
            'Mobile app cross-platform dengan React Native/Flutter, mendukung iOS dan Android.',
            'Aplikasi mobile dengan fitur offline-first, sync data, dan push notification.',
        ];

        return $this->state(fn (array $attributes) => [
            'title' => $this->faker->randomElement($mobileApps),
            'description' => $this->faker->randomElement($mobileDescriptions),
            'links' => 'https://play.google.com/store/apps/details?id=com.example.' . $this->faker->slug(),
        ]);
    }

    /**
     * State untuk web application
     */
    public function webApp(): static
    {
        $webApps = [
            'Sistem POS (Point of Sale)',
            'Dashboard Analytics', 
            'Sistem CRM Customer',
            'Platform Learning Management',
            'Sistem HRD dan Payroll'
        ];

        return $this->state(fn (array $attributes) => [
            'title' => $this->faker->randomElement($webApps),
        ]);
    }

    /**
     * State untuk product yang sudah dihapus (soft delete)
     */
    public function deleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'deleted_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ]);
    }

    /**
     * State untuk product premium/featured
     */
    public function premium(): static
    {
        $premiumProducts = [
            'Enterprise Resource Planning (ERP)',
            'Advanced Analytics Platform',
            'AI-Powered Customer Service',
            'Blockchain Payment System',
            'Cloud Infrastructure Management'
        ];

        $premiumDescriptions = [
            'Solusi enterprise-grade dengan teknologi terdepan, scalability tinggi, dan support 24/7.',
            'Platform premium dengan fitur advanced analytics, machine learning, dan AI integration.',
            'Sistem premium dengan arsitektur cloud-native, microservices, dan high availability.'
        ];

        return $this->state(fn (array $attributes) => [
            'title' => $this->faker->randomElement($premiumProducts),
            'description' => $this->faker->randomElement($premiumDescriptions),
            'published' => true,
        ]);
    }
}