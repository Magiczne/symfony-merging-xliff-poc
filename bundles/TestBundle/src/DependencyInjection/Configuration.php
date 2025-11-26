<?php

namespace TestBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('test');

        $treeBuilder->getRootNode()
            ->children()
                ->booleanNode('auto_register_merging_xliff_file_loader')->isRequired()->end()
            ->end();

        return $treeBuilder;
    }
}