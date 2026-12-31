<?php

declare(strict_types = 1);

namespace Consistence\Type\String;

class Utf8StringType extends \Consistence\ObjectPrototype
{

	final public function __construct()
	{
		throw new \Consistence\StaticClassException();
	}

	public static function length(string $string): int
	{
		return (int) preg_match_all('~[^\x80-\xBF]~', $string); // counts all bytes except UTF-8 continuation bytes
	}

}
