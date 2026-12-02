<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Levée lorsqu'une opération dépasse l'encours ou le solde disponible du client.
 */
class MontantSuperieurEncoursException extends RuntimeException
{
}
