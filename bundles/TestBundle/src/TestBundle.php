<?php

namespace TestBundle;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;
use TestBundle\DependencyInjection\Compiler\MergingXliffFileLoaderPass;

class TestBundle extends Bundle
{
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->addCompilerPass(new MergingXliffFileLoaderPass());
    }
}