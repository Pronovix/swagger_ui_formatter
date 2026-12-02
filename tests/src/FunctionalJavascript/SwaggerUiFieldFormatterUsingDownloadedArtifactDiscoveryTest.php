<?php

declare(strict_types = 1);

namespace Drupal\Tests\swagger_ui_formatter\FunctionalJavascript;

use Drupal\swagger_ui_formatter\SwaggerUiLibraryDiscovery\SwaggerUiLibraryDiscoveryFromDownloadedArtifact;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests Swagger UI FF by using the downloaded artifact discovery.
 *
 * @internal This class is not part of the module's public programming API.
 */
#[RunTestsInSeparateProcesses]
final class SwaggerUiFieldFormatterUsingDownloadedArtifactDiscoveryTest extends SwaggerUiFieldFormatterTestBase {

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    // @phpstan-ignore staticMethod.impossibleType
    self::assertInstanceOf(SwaggerUiLibraryDiscoveryFromDownloadedArtifact::class, $this->container->get('swagger_ui_formatter.swagger_ui_library_discovery'));
  }

}
