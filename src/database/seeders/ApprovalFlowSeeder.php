<?php

namespace Database\Seeders;

use App\Models\ApprovalFlow;
use Illuminate\Database\Seeder;

class ApprovalFlowSeeder extends Seeder
{
    public function run(): void
    {
        ApprovalFlow::query()->updateOrCreate(
            ['name' => 'Office purchases'],
            ['flow' => [
                'steps' => [
                    [
                        'id' => 'step_manager',
                        'type' => 'approval',
                        'name' => 'Line manager approval',
                        'settings' => ['approvers' => ['manager'], 'rule' => 'any', 'count' => 1],
                        'when' => null,
                        'reminder_days' => 2,
                    ],
                    [
                        'id' => 'step_budget',
                        'type' => 'budget-check',
                        'name' => 'Budget check',
                        'settings' => ['budget_code' => 'OPS-100'],
                        'when' => null,
                        'reminder_days' => null,
                    ],
                    [
                        'id' => 'step_director',
                        'type' => 'approval',
                        'name' => 'Director approval',
                        'settings' => ['approvers' => ['director'], 'rule' => 'any', 'count' => 1],
                        'when' => [
                            'type' => 'value',
                            'settings' => ['field' => 'amount', 'operator' => 'greater_than', 'value' => '10000'],
                        ],
                        'reminder_days' => null,
                    ],
                ],
                'settings' => [],
            ]],
        );
    }
}
