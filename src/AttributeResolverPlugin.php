<?php
declare(strict_types=1);

namespace Cake\AttributeResolver;

use Cake\AttributeResolver\Command\AttributesInspectCommand;
use Cake\AttributeResolver\Command\AttributesListCommand;
use Cake\AttributeResolver\Command\AttributesWarmCommand;
use Cake\Console\CommandCollection;
use Cake\Core\BasePlugin;
use Override;

/**
 * AttributeResolver Plugin class.
 */
class AttributeResolverPlugin extends BasePlugin
{
    /**
     * @inheritDoc
     */
    #[Override]
    public function console(CommandCollection $commands): CommandCollection
    {
        $commands->addMany([
            'attributes warm' => AttributesWarmCommand::class,
            'attributes list' => AttributesListCommand::class,
            'attributes inspect' => AttributesInspectCommand::class,
        ]);

        return $commands;
    }
}
