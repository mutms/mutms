<?php
// This file is part of MuTMS suite of plugins for Moodle™ LMS.
//
// This program is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// This program is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with this program.  If not, see <https://www.gnu.org/licenses/>.

// phpcs:disable moodle.Files.BoilerplateComment.CommentEndedTooSoon
// phpcs:disable moodle.Files.LineLength.TooLong
// phpcs:disable moodle.Files.LineLength.MaxExceeded

namespace tool_mureport\phpunit\mureport\filter;

use tool_mureport\mureport\filter\text;
use tool_mureport\mureport\filter\select;
use tool_mureport\mureport\filter\boolean;
use tool_mureport\mureport\filter\picker;
use tool_mureport\mureport\filter\date;
use tool_mureport\mureport\filter\email;
use tool_mureport\mureport\filter\number;
use tool_mureport\mureport\filter\checkboxes;
use tool_mureport\mureport\filter;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Filter tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(text::class)]
#[CoversClass(select::class)]
#[CoversClass(boolean::class)]
#[CoversClass(date::class)]
#[CoversClass(email::class)]
#[CoversClass(number::class)]
#[CoversClass(picker::class)]
#[CoversClass(checkboxes::class)]
#[CoversClass(\tool_mureport\mureport\util\filter_options_trait::class)]
#[CoversClass(filter::class)]
#[Group('MuTMS')]
final class filter_test extends \advanced_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Count users matching filter.
     *
     * @param filter $filter
     * @param array $value
     * @return int
     */
    private function count_users(filter $filter, array $value): int {
        global $DB;
        $sql = $filter->get_sql($value);
        return $DB->count_records_sql("SELECT COUNT(1) FROM {user} u WHERE u.username LIKE 'test%' AND {$sql->sql}", $sql->params);
    }

    public function test_text(): void {
        $filter = new text('u', 'firstname', 'First name', new \tool_mulib\local\sql('u.firstname'));
                $this->assertSame(['id' => 'u:firstname', 'type' => 'text', 'title' => 'First name', 'description' => null], $filter->export_for_ui());

        $this->assertSame(['value' => 'abc'], $filter->clean_value(['value' => ' abc ']));
        $this->assertSame(['value' => str_repeat('x', 255)], $filter->clean_value(['value' => str_repeat('x', 300)]));
        $this->assertNull($filter->clean_value(['value' => ' ']));
        $this->assertNull($filter->clean_value(['value' => 1]));
        $this->assertNull($filter->clean_value('abc'));
        $this->assertNull($filter->clean_value([]));

        $this->getDataGenerator()->create_user(['username' => 'test1', 'firstname' => 'Žluťoučký kůň']);
        $this->getDataGenerator()->create_user(['username' => 'test2', 'firstname' => '50%_done']);
        $this->assertSame(1, $this->count_users($filter, ['value' => 'ŽLUŤ']));
        $this->assertSame(1, $this->count_users($filter, ['value' => '%_']));
        $this->assertSame(0, $this->count_users($filter, ['value' => '%d']));
    }

    public function test_select(): void {
        $filter = new select('u', 'country', 'Country', 'u.country');
        $filter->set_options(fn() => ['CZ' => 'Czechia', 'SK' => 'Slovakia', 0 => 'Zero']);
        $this->assertSame([
            'id' => 'u:country',
            'type' => 'select',
            'title' => 'Country',
            'description' => null,
            'options' => [
                ['value' => 'CZ', 'label' => 'Czechia'],
                ['value' => 'SK', 'label' => 'Slovakia'],
                ['value' => '0', 'label' => 'Zero'],
            ],
        ], $filter->export_for_ui());

        $this->assertSame(['value' => 'CZ'], $filter->clean_value(['value' => 'CZ']));
        $this->assertSame(['value' => '0'], $filter->clean_value(['value' => 0]));
        $this->assertNull($filter->clean_value(['value' => 'cz']));
        $this->assertNull($filter->clean_value(['value' => ['CZ']]));
        $this->assertNull($filter->clean_value(['CZ']));

        $this->getDataGenerator()->create_user(['username' => 'test1', 'country' => 'CZ']);
        $this->getDataGenerator()->create_user(['username' => 'test2', 'country' => 'SK']);
        $this->assertSame(1, $this->count_users($filter, ['value' => 'SK']));
    }

    public function test_checkboxes(): void {
        $filter = new checkboxes('u', 'auth', 'Authentication', 'u.auth');
        $filter->set_options(fn() => ['manual' => 'Manual', 'nologin' => 'No login', 'email' => 'Email']);
        $this->assertSame('checkboxes', $filter->export_for_ui()['type']);
        $this->assertCount(3, $filter->export_for_ui()['options']);

        $this->assertSame(['values' => ['manual', 'email']], $filter->clean_value(['values' => ['manual', 'email', 'manual', 'xx', ['x']]]));
        $this->assertNull($filter->clean_value(['values' => []]));
        $this->assertNull($filter->clean_value(['values' => ['xx']]));
        $this->assertSame(['values' => ['manual']], $filter->clean_value(['value' => 'manual']));
        $this->assertNull($filter->clean_value(['value' => 'xx']));
        $this->assertNull($filter->clean_value(['value' => ['manual']]));
        $this->assertNull($filter->clean_value('manual'));

        $this->getDataGenerator()->create_user(['username' => 'test1', 'auth' => 'manual']);
        $this->getDataGenerator()->create_user(['username' => 'test2', 'auth' => 'nologin']);
        $this->getDataGenerator()->create_user(['username' => 'test3', 'auth' => 'email']);
        $this->assertSame(1, $this->count_users($filter, ['values' => ['nologin']]));
        $this->assertSame(2, $this->count_users($filter, ['values' => ['nologin', 'email']]));
    }

    public function test_email(): void {
        $filter = new email('u', 'email', 'Email', 'u.email');
        $this->assertSame('email', $filter->export_for_ui()['type']);
        $this->assertSame(['value' => '@example.org'], $filter->clean_value(['value' => ' @example.org ']));
        $this->assertNull($filter->clean_value(['value' => '']));

        $this->getDataGenerator()->create_user(['username' => 'test1', 'email' => 'test1@example.com']);
        $this->getDataGenerator()->create_user(['username' => 'test2', 'email' => 'Test2@Example.org']);
        $this->assertSame(1, $this->count_users($filter, ['value' => '@example.org']));
    }

    public function test_number(): void {
        $filter = new number('u', 'id', 'Id', 'u.id');
        $this->assertSame('number', $filter->export_for_ui()['type']);
        $this->assertFalse($filter->export_for_ui()['decimal']);
        $this->assertSame(['from' => 1, 'to' => 2], $filter->clean_value(['from' => 1, 'to' => 2]));
        $this->assertNull($filter->clean_value(['from' => 1, 'to' => 2.5]));
        $this->assertSame(['to' => 0], $filter->clean_value(['from' => '', 'to' => 0]));
        $this->assertSame(['from' => 3, 'to' => 2], $filter->clean_value(['from' => 3, 'to' => 2]));
        $this->assertNull($filter->clean_value(['from' => '1']));
        $this->assertNull($filter->clean_value(['from' => INF]));
        $this->assertNull($filter->clean_value([]));

        $user1 = $this->getDataGenerator()->create_user(['username' => 'test1']);
        $user2 = $this->getDataGenerator()->create_user(['username' => 'test2']);
        $this->assertSame(1, $this->count_users($filter, ['from' => $user1->id, 'to' => $user1->id]));
        $this->assertSame(2, $this->count_users($filter, ['from' => $user1->id]));
        $this->assertSame(1, $this->count_users($filter, ['from' => $user1->id, 'to' => $user2->id - 1]));

        $filter = (new number('u', 'trackforums', 'Credits', 'u.trackforums + 0.5'))->set_decimal();
        $this->assertTrue($filter->export_for_ui()['decimal']);
        $this->assertSame(['from' => 0.5, 'to' => 1], $filter->clean_value(['from' => 0.5, 'to' => 1]));
        $this->assertNull($filter->clean_value(['from' => NAN]));
        $this->assertSame(2, $this->count_users($filter, ['from' => 0.5, 'to' => 0.5]));
        $this->assertSame(0, $this->count_users($filter, ['from' => 0.75]));
    }

    public function test_picker(): void {
        $filter = (new picker('u', 'country', 'Country', 'u.country'))
            ->set_labels(fn(array $values): array => array_intersect_key(['CZ' => 'Czechia', 'SK' => 'Slovakia'], array_flip($values)));
        $this->assertSame('picker', $filter->export_for_ui()['type']);
        $this->assertNull($filter->export_for_ui()['options']);
        $this->assertSame(['values' => ['CZ', 'XX']], $filter->clean_value(['values' => ['CZ', 'CZ', 'XX', 'a,b', '', ['x']]]));
        $this->assertSame(['values' => ['SK']], $filter->clean_value(['value' => 'SK']));
        $this->assertNull($filter->clean_value(['values' => []]));
        $this->assertSame(['CZ' => 'Czechia', 'XX' => 'XX'], $filter->get_labels(['CZ', 'XX']));
        $this->assertSame([], $filter->get_labels([]));

        $user = $this->getDataGenerator()->create_user(['username' => 'test1', 'country' => 'CZ']);
        $this->getDataGenerator()->create_user(['username' => 'test2', 'country' => 'SK']);
        $this->getDataGenerator()->create_user(['username' => 'test3', 'country' => 'AT']);
        $this->assertSame(2, $this->count_users($filter, ['values' => ['CZ', 'SK']]));

        $filter = (new picker('u', 'id', 'Id', 'u.id'))->set_integer_values();
        $this->assertSame(['values' => ['2', '5']], $filter->clean_value(['values' => [2, '5', '0', '-1', 'x', '05']]));
        $this->assertNull($filter->clean_value(['values' => ['abc']]));
        $this->assertSame(1, $this->count_users($filter, ['values' => [(string)$user->id]]));
    }

    public function test_clean_value_mode(): void {
        $filters = [
            [new text('u', 'city', 'City', 'u.city'), ['value' => 'Prague']],
            [(new select('u', 'auth', 'Authentication', 'u.auth'))->set_options(fn() => ['manual' => 'Manual']), ['value' => 'manual']],
            [(new checkboxes('u', 'auth', 'Authentication', 'u.auth'))->set_options(fn() => ['manual' => 'Manual']), ['values' => ['manual']]],
            [new boolean('u', 'suspended', 'Suspended', 'u.suspended'), ['value' => 1]],
            [new date('u', 'lastaccess', 'Last access', 'u.lastaccess'), ['from' => 1000]],
            [new email('u', 'email', 'Email', 'u.email'), ['value' => '@example.com']],
            [new number('u', 'id', 'Id', 'u.id'), ['from' => 1]],
            [new picker('u', 'country', 'Country', 'u.country'), ['values' => ['CZ']]],
        ];
        foreach ($filters as [$filter, $value]) {
            $this->assertSame($value, $filter->clean_value($value));
            $this->assertSame($value, $filter->clean_value($value + ['mode' => null]));
            $this->assertNull($filter->clean_value($value + ['mode' => 'exact']));
            $this->assertNull($filter->clean_value($value + ['mode' => '']));
        }
    }

    public function test_boolean(): void {
        $filter = new boolean('u', 'suspended', 'Suspended', 'u.suspended');
                $this->assertSame(['id' => 'u:suspended', 'type' => 'boolean', 'title' => 'Suspended', 'description' => null], $filter->export_for_ui());

        $this->assertSame(['value' => 1], $filter->clean_value(['value' => true]));
        $this->assertSame(['value' => 1], $filter->clean_value(['value' => '1']));
        $this->assertSame(['value' => 0], $filter->clean_value(['value' => 0]));
        $this->assertSame(['value' => 0], $filter->clean_value(['value' => false]));
        $this->assertNull($filter->clean_value(['value' => 'yes']));
        $this->assertNull($filter->clean_value(['value' => null]));
        $this->assertNull($filter->clean_value([]));

        $this->getDataGenerator()->create_user(['username' => 'test1', 'suspended' => 1]);
        $this->getDataGenerator()->create_user(['username' => 'test2']);
        $this->getDataGenerator()->create_user(['username' => 'test3']);
        $this->assertSame(1, $this->count_users($filter, ['value' => 1]));
        $this->assertSame(2, $this->count_users($filter, ['value' => 0]));
    }

    public function test_date(): void {
        $this->setTimezone('Europe/Prague');
        $this->setAdminUser();
        $filter = new date('u', 'lastaccess', 'Last access', 'u.lastaccess');
        $data = $filter->export_for_ui();
        $this->assertSame('date', $data['type']);
        $this->assertSame('Europe/Prague', $data['datetime']['timezone']);
        $this->assertSame('Y-m-d', $data['datetime']['dateformat']);

        $jan1 = make_timestamp(2026, 1, 1, 0, 0, 0);
        $jan1end = make_timestamp(2026, 1, 1, 23, 59, 0);
        $this->assertSame(['from' => $jan1], $filter->clean_value(['from' => $jan1, 'to' => '']));
        $this->assertSame(['to' => $jan1end], $filter->clean_value(['to' => $jan1end]));
        $this->assertSame(['from' => $jan1, 'to' => $jan1end], $filter->clean_value(['from' => $jan1, 'to' => $jan1end]));
        $this->assertSame(['from' => $jan1end, 'to' => $jan1], $filter->clean_value(['from' => $jan1end, 'to' => $jan1]));
        $this->assertNull($filter->clean_value(['from' => '2026-01-01']));
        $this->assertNull($filter->clean_value(['from' => (string)$jan1]));
        $this->assertNull($filter->clean_value(['from' => 1.5]));
        $this->assertNull($filter->clean_value([]));
        $this->assertNull($filter->clean_value($jan1));

        $this->getDataGenerator()->create_user(['username' => 'test1', 'lastaccess' => 0]);
        $this->getDataGenerator()->create_user(['username' => 'test2', 'lastaccess' => $jan1]);
        $this->getDataGenerator()->create_user(['username' => 'test3', 'lastaccess' => make_timestamp(2026, 1, 1, 23, 59, 59)]);
        $this->getDataGenerator()->create_user(['username' => 'test4', 'lastaccess' => make_timestamp(2026, 1, 2, 0, 0, 0)]);
        $this->assertSame(2, $this->count_users($filter, ['from' => $jan1, 'to' => $jan1end]));
        $this->assertSame(3, $this->count_users($filter, ['from' => $jan1]));
        $this->assertSame(3, $this->count_users($filter, ['to' => make_timestamp(2026, 1, 2, 0, 0, 0)]));
        $this->assertSame(1, $this->count_users($filter, ['from' => make_timestamp(2026, 1, 2, 0, 0, 0)]));
    }
}
