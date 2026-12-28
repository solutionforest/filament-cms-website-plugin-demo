<?php

namespace App\Flows;

use Filament\Forms\Components\TextInput;
use SolutionForest\FilamentFlowBuilder\Data\Outcome;
use SolutionForest\FilamentFlowBuilder\Data\Step;
use SolutionForest\FilamentFlowBuilder\Definitions\FlowDefinition;
use SolutionForest\FilamentFlowBuilder\Steps\AbstractStepType;

class BudgetCheckStep extends AbstractStepType
{
    public static function key(): string
    {
        return 'budget-check';
    }

    public function label(): string
    {
        return 'Budget check';
    }

    public function description(): string
    {
        return 'Confirm the budget code has room for it.';
    }

    public function icon(): string
    {
        return 'heroicon-m-banknotes';
    }

    public function color(): string
    {
        return 'info';
    }

    public function schema(FlowDefinition $definition): array
    {
        return [
            TextInput::make('budget_code')->label('Budget code')->live(onBlur: true),
        ];
    }

    public function summary(Step $step, FlowDefinition $definition): array
    {
        return filled($step->settings['budget_code'] ?? null) ? ['Code '.$step->settings['budget_code']] : [];
    }

    public function outcomes(Step $step, FlowDefinition $definition): array
    {
        return [
            new Outcome('funded', 'Funded', Outcome::NEXT, 'success'),
            new Outcome('no-budget', 'No budget', Outcome::START, 'danger'),
        ];
    }

    public function validate(Step $step, FlowDefinition $definition): array
    {
        return blank($step->settings['budget_code'] ?? null) ? ['Give the budget code.'] : [];
    }
}
