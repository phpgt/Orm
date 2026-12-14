<?php
namespace GT\Orm\Test;

use GT\Orm\Metadata\BackedEnumMetadata;
use LogicException;
use PHPUnit\Framework\TestCase;

enum PriorityForMetadata:int { case High = 7; }
enum InvalidUnitEnumForMetadata { case High; }

class BackedEnumMetadataTest extends TestCase {
	public function testIntegerBackingValueIsHydratedFromDatabaseString():void {
		$sut = new BackedEnumMetadata();
		self::assertSame("int", $sut->backingType(PriorityForMetadata::class));
		self::assertSame(PriorityForMetadata::High, $sut->fromDatabase(PriorityForMetadata::class, "7"));
	}

	public function testUnitEnumsAreRejected():void {
		self::expectException(LogicException::class);
		self::expectExceptionMessage("is not a backed enumeration");
		(new BackedEnumMetadata())->backingType(InvalidUnitEnumForMetadata::class);
	}
}
