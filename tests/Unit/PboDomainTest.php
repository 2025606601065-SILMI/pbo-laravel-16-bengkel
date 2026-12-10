<?php

namespace Tests\Unit;

use App\Domain\Billing\AbstractChargeItem;
use App\Domain\Billing\ServiceLaborCharge;
use App\Domain\Billing\SparepartCharge;
use App\Domain\Vehicle\AbstractServiceSchedule;
use App\Domain\Vehicle\CarServiceSchedule;
use App\Domain\Vehicle\MotorcycleServiceSchedule;
use App\Exceptions\InsufficientStockException;
use App\Support\InvoiceNumberGenerator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class PboDomainTest extends TestCase
{
    public function test_abstract_classes_cannot_be_instantiated_directly(): void
    {
        $chargeReflection = new ReflectionClass(AbstractChargeItem::class);
        $scheduleReflection = new ReflectionClass(AbstractServiceSchedule::class);

        $this->assertTrue($chargeReflection->isAbstract());
        $this->assertTrue($scheduleReflection->isAbstract());
    }

    public function test_encapsulation_rejects_negative_price_or_quantity(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ServiceLaborCharge(1, 'Jasa Servis', -5000, 1);
    }

    public function test_polymorphism_between_sparepart_and_service_labor_charge(): void
    {
        $sparepart = new SparepartCharge(1, 'Oli MPX2', 55000, 2, 42000, 10);
        $service = new ServiceLaborCharge(2, 'Jasa Ganti Oli', 25000, 1);

        $this->assertTrue($sparepart->requiresStockDeduction());
        $this->assertFalse($service->requiresStockDeduction());

        $this->assertSame(110000, $sparepart->calculateSubtotal());
        $this->assertSame(26000, $sparepart->calculateProfit());

        $this->assertSame(25000, $service->calculateSubtotal());
        $this->assertSame(25000, $service->calculateProfit());
    }

    public function test_polymorphism_between_motorcycle_and_car_service_schedule(): void
    {
        $motor = new MotorcycleServiceSchedule('be1234ab', 10000);
        $mobil = new CarServiceSchedule('be5678cd', 20000);

        $this->assertSame(12000, $motor->calculateNextServiceKm());
        $this->assertSame(25000, $mobil->calculateNextServiceKm());
        $this->assertSame('Motor', $motor->getVehicleTypeLabel());
        $this->assertSame('Mobil', $mobil->getVehicleTypeLabel());
    }

    public function test_insufficient_stock_throws_custom_exception(): void
    {
        $this->expectException(InsufficientStockException::class);

        $sparepart = new SparepartCharge(1, 'Kampas Rem', 45000, 3, 28000, 1);
        $sparepart->validateAvailability();
    }

    public function test_final_static_invoice_number_generator(): void
    {
        $reflection = new ReflectionClass(InvoiceNumberGenerator::class);
        $this->assertTrue($reflection->isFinal());

        $invoice = InvoiceNumberGenerator::generate('261208');
        $this->assertTrue(InvoiceNumberGenerator::isValidFormat($invoice));
    }
}
