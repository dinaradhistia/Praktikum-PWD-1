<?php
class Hewan
{
    private $nama;
    private $umur;

    function setNama($name)
    {
        $this->nama = $name;
    }

    function setUmur($age)
    {
        $this->umur = $age;
    }

    function getNama()
    {
        return $this->nama;
    }

    function getUmur()
    {
        return $this->umur;
    }
}

class Kucing extends Hewan
{
    function getSuara()
    {
        return "Meow!";
    }

    function getJenis()
    {
        return "Kucing";
    }
}

class Anjing extends Hewan
{
    function getSuara()
    {
        return "Woof!";
    }

    function getJenis()
    {
        return "Anjing";
    }
}
