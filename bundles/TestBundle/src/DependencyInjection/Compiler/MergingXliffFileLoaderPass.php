<?php

namespace TestBundle\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use TestBundle\Translation\Loader\MergingXliffFileLoader;

class MergingXliffFileLoaderPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (
            $container->hasParameter('test.auto_register_merging_xliff_file_loader') &&
            $container->getParameter('test.auto_register_merging_xliff_file_loader') === true
        ) {
            $container->getDefinition('translation.loader.xliff')->setClass(MergingXliffFileLoader::class);
            $container->getParameterBag()->remove('test.auto_register_merging_xliff_file_loader');
        }
    }
}