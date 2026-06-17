<?php
class Simulator {
    private $teams = [
        'Argentina'=>2138,'France'=>2100,'Brazil'=>2090,'England'=>2050,
        'Belgium'=>2020,'Portugal'=>2000,'Spain'=>2025,'Netherlands'=>1990,
        'Italy'=>1980,'Germany'=>1970,'Croatia'=>1940,'Uruguay'=>1930,
        'Morocco'=>1920,'USA'=>1910,'Mexico'=>1900,'Colombia'=>1890,
        'Japan'=>1860,'South Korea'=>1850,'Iran'=>1840,'Australia'=>1830,
        'Senegal'=>1820,'Egypt'=>1810,'Algeria'=>1800,'Nigeria'=>1790,
        'Ivory Coast'=>1780,'Ghana'=>1770,'Cameroon'=>1760,'Tunisia'=>1750,
        'Saudi Arabia'=>1740,'Qatar'=>1730,'Canada'=>1720,'Ecuador'=>1710,
        'Peru'=>1700,'Chile'=>1690,'Switzerland'=>1680,'Denmark'=>1670,
        'Austria'=>1660,'Sweden'=>1650,'Poland'=>1640,'Ukraine'=>1630,
        'Turkey'=>1620,'Scotland'=>1610,'Wales'=>1600,'Serbia'=>1590,
        'Russia'=>1580,'Hungary'=>1570,'Norway'=>1560,'Czech Republic'=>1550,
        'Romania'=>1540,'Greece'=>1530
    ];
    private $groups = [];
    public function __construct() {
        $sorted = array_keys($this->teams);
        usort($sorted, fn($a,$b) => $this->teams[$b] <=> $this->teams[$a]);
        $pots = array_chunk($sorted, 16);
        for ($g=0; $g<16; $g++) {
            $this->groups[chr(65+$g)] = [$pots[0][$g], $pots[1][$g], $pots[2][$g]];
        }
    }
    public function getAllMatches() {
        $matches = [];
        foreach ($this->groups as $grp => $teams) {
            foreach ([[0,1],[0,2],[1,2]] as $p) {
                $matches[] = ['team1'=>$teams[$p[0]],'team2'=>$teams[$p[1]],'stage'=>'group','group'=>$grp];
            }
        }
        $knockout = [
            ['id'=>'R32_1','t1'=>'1A','t2'=>'2B'],['id'=>'R32_2','t1'=>'1C','t2'=>'2D'],
            ['id'=>'R32_3','t1'=>'1E','t2'=>'2F'],['id'=>'R32_4','t1'=>'1G','t2'=>'2H'],
            ['id'=>'R32_5','t1'=>'1I','t2'=>'2J'],['id'=>'R32_6','t1'=>'1K','t2'=>'2L'],
            ['id'=>'R32_7','t1'=>'1M','t2'=>'2N'],['id'=>'R32_8','t1'=>'1O','t2'=>'2P'],
            ['id'=>'R32_9','t1'=>'1B','t2'=>'2A'],['id'=>'R32_10','t1'=>'1D','t2'=>'2C'],
            ['id'=>'R32_11','t1'=>'1F','t2'=>'2E'],['id'=>'R32_12','t1'=>'1H','t2'=>'2G'],
            ['id'=>'R32_13','t1'=>'1J','t2'=>'2I'],['id'=>'R32_14','t1'=>'1L','t2'=>'2K'],
            ['id'=>'R32_15','t1'=>'1N','t2'=>'2M'],['id'=>'R32_16','t1'=>'1P','t2'=>'2O'],
            ['id'=>'R16_1','t1'=>'W R32_1','t2'=>'W R32_2'],['id'=>'R16_2','t1'=>'W R32_3','t2'=>'W R32_4'],
            ['id'=>'R16_3','t1'=>'W R32_5','t2'=>'W R32_6'],['id'=>'R16_4','t1'=>'W R32_7','t2'=>'W R32_8'],
            ['id'=>'R16_5','t1'=>'W R32_9','t2'=>'W R32_10'],['id'=>'R16_6','t1'=>'W R32_11','t2'=>'W R32_12'],
            ['id'=>'R16_7','t1'=>'W R32_13','t2'=>'W R32_14'],['id'=>'R16_8','t1'=>'W R32_15','t2'=>'W R32_16'],
            ['id'=>'QF_1','t1'=>'W R16_1','t2'=>'W R16_2'],['id'=>'QF_2','t1'=>'W R16_3','t2'=>'W R16_4'],
            ['id'=>'QF_3','t1'=>'W R16_5','t2'=>'W R16_6'],['id'=>'QF_4','t1'=>'W R16_7','t2'=>'W R16_8'],
            ['id'=>'SF_1','t1'=>'W QF_1','t2'=>'W QF_2'],['id'=>'SF_2','t1'=>'W QF_3','t2'=>'W QF_4'],
            ['id'=>'FINAL','t1'=>'W SF_1','t2'=>'W SF_2'],
        ];
        foreach ($knockout as $k) {
            $matches[] = ['team1'=>$k['t1'],'team2'=>$k['t2'],'stage'=>'knockout','group'=>$k['id']];
        }
        return $matches;
    }
}