<?php declare(strict_types=1);

use Act\NewsletterCheckout\Subscriber\CheckoutConfirmSubscriber;
use Shopware\Core\Content\Newsletter\SalesChannel\NewsletterSubscribeRoute;
use Shopware\Core\System\SalesChannel\Context\SalesChannelContextFactory;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set(CheckoutConfirmSubscriber::class)
        ->args([
            service('newsletter_recipient.repository'),
            service(SystemConfigService::class),
            service(NewsletterSubscribeRoute::class),
            service('request_stack'),
            service(SalesChannelContextFactory::class),
            service('logger'),
        ])
        ->tag('kernel.event_subscriber');
};
