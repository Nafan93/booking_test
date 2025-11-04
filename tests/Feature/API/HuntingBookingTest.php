<?php

namespace Tests\Feature\API;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class HuntingBookingTest
 *
 * Тестирует API эндпоинт /api/bookings, обеспечивающий логику создания бронирований охоты.
 *
 * Проверяются:
 *  - успешное создание бронирования;
 *  - ошибки валидации (дата, количество участников, наличие гида и пр.);
 *  - обработка конфликтных бронирований (гид уже занят на дату).
 *
 * @package Tests\Feature\API
 */
class HuntingBookingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Создаёт тестового гида.
     *
     * @return Guide
     */
    private function createGuide(): Guide
    {
        return Guide::factory()->create();
    }

    /**
     * Проверяет, что бронирование создаётся успешно при валидных данных.
     *
     * @return void
     */
    public function test_it_creates_booking_successfully(): void
    {
        $guide = $this->createGuide();

        $response = $this->postJson('/api/bookings', [
            'tour_name' => 'Охота на уток',
            'hunter_name' => 'Иван',
            'guide_id' => $guide->id,
            'date' => now()->addDay()->toDateString(),
            'participants_count' => 5,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Бронирование успешно создано.',
                'data' => [
                    'tour_name' => 'Охота на уток',
                    'hunter_name' => 'Иван',
                    'participants_count' => 5,
                    'guide' => [
                        'id' => $guide->id,
                    ],
                ],
            ]);

        $this->assertDatabaseHas('hunting_bookings', [
            'tour_name' => 'Охота на уток',
            'guide_id' => $guide->id,
        ]);
    }

    /**
     * Проверяет, что нельзя забронировать гида на ту же дату дважды.
     *
     * @return void
     */
    public function test_it_fails_if_guide_already_booked_on_date(): void
    {
        $guide = $this->createGuide();
        $date = now()->addDay()->toDateString();

        // Существующее бронирование
        HuntingBooking::factory()->create([
            'guide_id' => $guide->id,
            'date' => $date,
        ]);

        $response = $this->postJson('/api/bookings', [
            'tour_name' => 'Охота на кабанов',
            'hunter_name' => 'Пётр',
            'guide_id' => $guide->id,
            'date' => $date,
            'participants_count' => 3,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['date'])
            ->assertJsonFragment(['Этот гид уже забронирован на выбранную дату.']);
    }

    /**
     * Проверяет, что нельзя создать бронирование с количеством участников 0.
     *
     * @return void
     */
    public function test_it_fails_if_participants_count_is_zero(): void
    {
        $guide = $this->createGuide();

        $response = $this->postJson('/api/bookings', [
            'tour_name' => 'Охота на зайца',
            'hunter_name' => 'Антон',
            'guide_id' => $guide->id,
            'date' => now()->addDay()->toDateString(),
            'participants_count' => 0,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['participants_count']);
    }

    /**
     *  Проверяет, что нельзя указать количество участников больше 10.
     *
     * @return void
     */
    public function test_it_fails_if_participants_count_exceeds_max(): void
    {
        $guide = $this->createGuide();

        $response = $this->postJson('/api/bookings', [
            'tour_name' => 'Охота на медведя',
            'hunter_name' => 'Сергей',
            'guide_id' => $guide->id,
            'date' => now()->addDay()->toDateString(),
            'participants_count' => 15,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['participants_count']);
    }

    /**
     *  Проверяет, что нельзя создать бронирование на прошедшую дату.
     *
     * @return void
     */
    public function test_it_fails_if_date_in_past(): void
    {
        $guide = $this->createGuide();

        $response = $this->postJson('/api/bookings', [
            'tour_name' => 'Охота вчера',
            'hunter_name' => 'Олег',
            'guide_id' => $guide->id,
            'date' => now()->subDay()->toDateString(),
            'participants_count' => 4,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['date']);
    }

    /**
     *  Проверяет, что нельзя создать бронирование с несуществующим гидом.
     *
     * @return void
     */
    public function test_it_fails_if_guide_does_not_exist(): void
    {
        $response = $this->postJson('/api/bookings', [
            'tour_name' => 'Охота на лося',
            'hunter_name' => 'Михаил',
            'guide_id' => 999,
            'date' => now()->addDay()->toDateString(),
            'participants_count' => 4,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['guide_id']);
    }

    /**
     * Проверяет, что все обязательные поля должны быть заполнены.
     *
     * @return void
     */
    public function test_it_fails_if_required_fields_are_missing(): void
    {
        $response = $this->postJson('/api/bookings', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'tour_name',
                'hunter_name',
                'guide_id',
                'date',
                'participants_count',
            ]);
    }
}
