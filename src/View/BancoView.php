<?php

namespace View;

use Model\Banco;

class BancoView
{
    public function mostrarResumen(Banco $banco): string
    {
        $clientes = $banco->getClientes();
        $personas = [];
        $salida = "";

        foreach ($clientes as $cliente) {
            $salida .= $cliente->getNombre() . "<br>";
            if ($cliente->getTipo() === 'Persona') {
                $personas[] = $cliente;
            }
        }
        $salida .= "<br>";

        foreach ($personas as $persona) {
            $salida .= $persona->getNombre() . " - " . $persona->getIdentificacion() . "<br>";
        }
        $salida .= "<br>";

        foreach ($clientes as $cliente) {
            if ($cliente->getTipo() === 'Empresa') {
                $salida .= $cliente->getNombre() . " - " . $cliente->getRepre() . "<br>";
            }
        }
        $salida .= "<br>";

        foreach ($personas as $persona) {
            if ($persona->getEdad() < 18) {
                $salida .= $persona->getNombre() . "<br>";
            }
        }
        $salida .= "<br>";

        if (count($personas) > 0) {
            $masJoven = $personas[0];
            $masViejo = $personas[0];

            foreach ($personas as $persona) {
                if ($persona->getEdad() < $masJoven->getEdad()) {
                    $masJoven = $persona;
                }
                if ($persona->getEdad() > $masViejo->getEdad()) {
                    $masViejo = $persona;
                }
            }

            $salida .= $masJoven->getNombre() . " - " . $masJoven->getEdad() . "<br>";
            $salida .= $masViejo->getNombre() . " - " . $masViejo->getEdad() . "<br>";
        }

        return $salida;
    }
}
