<?php

namespace TestBundle\Translation\Loader;

use Symfony\Component\Translation\Exception\InvalidResourceException;
use Symfony\Component\Translation\Loader\LoaderInterface;
use Symfony\Component\Translation\Loader\XliffFileLoader;
use Symfony\Component\Translation\MessageCatalogue;

class MergingXliffFileLoader implements LoaderInterface
{
    private XliffFileLoader $xliffFileLoader;

    public function __construct()
    {
        $this->xliffFileLoader = new XliffFileLoader();
    }

    public function load(mixed $resource, string $locale, string $domain = 'messages'): MessageCatalogue
    {
        if (!is_string($resource)) {
            throw new InvalidResourceException("Unable to load $resource");
        }

        $resourceFileName = basename($resource);
        [$extendedDomain] = explode('.', $resourceFileName);
        [$actualDomain] = explode('+', $extendedDomain);

        return $this->xliffFileLoader->load($resource, $locale, $actualDomain);
    }
}
