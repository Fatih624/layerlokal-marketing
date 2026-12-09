<?php
/** Rough storyboard plates for Das vierte Rad. Art only; uploaded panels still win. */
function pino_skizze(int $s): string
{
    if ($s < 0 || $s >= 90) return '';
    $at = static fn (int $x, int $y, float $z, string $bit): string => '<g transform="translate('.$x.' '.$y.') scale('.$z.')">'.$bit.'</g>';
    $fig = static function(string $who, string $pose = '', int $look = 0): string {
        $skin='#f2bd89'; $ink='#433733'; $brown='#664531'; $mina='#4d727b'; $jan='#7c8660'; $red='#bf5c4d'; $orange='#d77b46';
        $arm = match($pose) {
            'up' => 'M-17 73l-16 7m50-7 18-36',
            'reach' => 'M-17 73l-16 15m50-15 28 10',
            'back' => 'M-17 73l-26 5m60-5 17 20',
            'both' => 'M-17 73l-24-11m58 11 22-13',
            default => 'M-17 72l-13 25m47-25 12 23'
        };
        $eyes='<circle cx="'.(-7+$look).'" cy="41" r="2"/><circle cx="'.(7+$look).'" cy="41" r="2"/>';
        if ($who==='p') {
            $art=''; foreach ([24,34,41,46,37,29,19,12] as $i=>$w) $art.='<path d="M'.(-$w+($pose==='up'?$i%2*4:0)).' '.(22+$i*10).'h'.(2*$w).'" stroke="'.$orange.'" stroke-width="8"/>';
            return '<path d="M-39 52h-13m94 0h13M-7 95v10m14-10v10" stroke="'.$brown.'"/>'.$art.'<circle cy="47" r="12" fill="#fff5e3"/><circle cx="'.($look*2).'" cy="'.($pose==='back'?51:47).'" r="5" fill="'.$ink.'"/><path d="M-5 60q5 6 10 0" fill="none"/>';
        }
        if ($who==='r') return '<path d="'.$arm.'M-11 88v17m22-17v17" stroke="'.$brown.'" fill="none"/><rect x="-28" y="26" width="56" height="62" rx="17" fill="'.$red.'"/><circle cx="-11" cy="50" r="9" fill="#fff4dd"/><circle cx="11" cy="50" r="9" fill="#fff4dd"/><path d="M-2 50h4m-6 15q4 3 8 0" fill="none"/><circle cx="'.(-11+$look).'" cy="50" r="2"/><circle cx="'.(11+$look).'" cy="50" r="2"/>';
        $hair = $who==='m' ? '<path d="M-22 52q-12-4-7-14-6-10 3-16 1-13 12-10 8-11 17-5 13-6 20 7 11 4 7 17 7 10-4 18l-9-18-14-6-18 7z" fill="'.$brown.'"/>' : '<path d="M-19 35q-8-22 13-24 19-4 24 11l1 14-9-14-22 8z" fill="'.$brown.'"/>';
        $legs=$pose==='walk'?'M-8 96l-19 17m35-17 16 17':($pose==='kneel'?'M-8 96l-12 10 15 3m13-13 20 8-7 8':'M-8 96l-5 17m21-17 5 17');
        return '<path d="'.$legs.'" fill="none" stroke="'.($who==='m'?$mina:$brown).'" stroke-width="7"/><path d="'.$arm.'" stroke="'.$skin.'" stroke-width="8" fill="none"/><path d="M-19 96l3-32Q0 57 16 64l4 32z" fill="'.($who==='m'?$mina:$jan).'"/><path d="M-10 66v13h20V66" stroke="#f6e5c4" fill="none"/><ellipse cy="41" rx="19" ry="22" fill="'.$skin.'"/>'.$hair.$eyes.'<path d="M-5 50q5 4 10 0" fill="none"/>';
    };
    $wheel = static fn (bool $oval=false, int $turn=0): string => '<circle r="47" fill="#504e4a"/><circle r="36" fill="#d5aa76"/><circle r="15" fill="#edd7ac"/><ellipse rx="'.($oval?10:7).'" ry="7" fill="#443735"/><path d="M0 -43v8" transform="rotate('.$turn.')" stroke="#e0c3a0"/>';
    $arrow = static fn (string $d): string => '<path d="'.$d.'" fill="none" stroke="#af4d37" stroke-width="3" marker-end="url(#a)"/>';
    $cart = static function(bool $flags, bool $stand, int $turn=0, bool $removed=false) use($at,$wheel): string {
        return '<path d="M-50 47L0 71l18-9" fill="none" stroke="#805d43" stroke-width="5"/>'
            .($stand?'<path d="M33 105l14-31 13 31z" fill="#b9a070"/>':'')
            .'<path d="M12 44l115-7 22 17-114 9z" fill="#f3d9b1"/><path d="M12 44l23 19v27L12 70zM35 63l114-9v28L35 90z" fill="#cfa171"/><path d="M41 73l102-8m-99 17 99-8" stroke="#ac7e54"/>'
            .$at(126,87,.43,$wheel(false,$turn)).($removed?'<path d="M50 89h18" stroke="#575b5e" stroke-width="5"/>':$at(49,92,.49,$wheel(false,$turn)))
            .($flags?'<path d="M48 51l20-31 13 25 14-31 17 26" stroke="#916947" fill="none"/><path d="M67 21l18 1-9 13z" fill="#bf5c4d"/><path d="M95 13l17 5-11 11z" fill="#d6a64e"/>':'');
    };
    $bench='<path d="M44 210h472v18H44z" fill="#c79b70"/><path d="M70 229v68m416-68v68" fill="none" stroke="#9e795a" stroke-width="8"/>';
    $flags = static fn (): string => '<path d="M90 95q185 87 398-24" fill="none"/><path d="M125 110l12 28 18-18zM281 130l16 27 16-29zM407 104l17 22 14-35z" fill="#bf5c4d"/><path d="M178 125l16 25 17-20zM336 125l18 24 18-31zM455 87l20 16 10-27z" fill="#d6a64e"/>';
    $press = static fn (int $dx, bool $on): string => '<rect x="123" y="48" width="300" height="225" rx="14" fill="#636d69"/><rect x="142" y="78" width="261" height="165" rx="7" fill="#d8e2d9"/><path d="M160 214h226M177 111h188m-94 1v47" fill="none" stroke="#5d6663"/><rect x="'.(189+$dx).'" y="132" width="47" height="33" rx="4" fill="#aa7752"/><path d="M'.(211+$dx).' 164v20" stroke="#a75038" stroke-width="4"/>'.($on?'<ellipse cx="273" cy="199" rx="55" ry="12" fill="none" stroke="#ae593d" stroke-width="4"/>':'').'<circle cx="380" cy="60" r="5" fill="#e2a84d"/>';
    $bg = $s<22||$s>=85 ? '<path d="M7 226h545M110 230L32 310m150-80-32 80m220-80 32 80m32-80 75 80M3 276h551" stroke="#cfb89e" fill="none"/><path d="M15 225V102l68-48 59 48v123m261 0V96l57-40 80 46v123" fill="#e9d8bd" stroke="#c6a889"/><path d="M38 129h41v45H38zm418-7h36v45h-36z" fill="#f7e7c9" stroke="#c6a889"/>' : '<path d="M0 245h560M48 68h132v11H48zm333 4h114v11H381zM75 299h410" stroke="#cbb096" fill="none"/><rect x="447" y="104" width="64" height="88" rx="3" fill="#ead4b5" stroke="#c3a788"/>';
    $art='';
    if ($s<=21) {
        $x= $s<8?224-$s*10:153;
        $art=$at($x,138,1.05,$cart($s!==21,false,$s*22));
        $art.=$at($x-66,$s===7?146:130,1.18,$fig('m',match($s){2,21=>'up',7=>'both',8,15,17=>'back',0,1,3,4=>'walk',default=>'reach'},$s===17?-3:2));
        if($s>=3&&$s!==6&&$s!==7) $art.=$at($x+208,162, .86,$fig('p',$s===19?'up':($s===5?'back':'reach'),$s===20?-2:1));
        if($s>=10) $art.=$at(476-($s===11?17:0),160,.88,$fig('r',in_array($s,[10,14],true)?'reach':'',-3));
        if($s===4||$s===11) $art.=$arrow('M151 263H93');
        if($s===5||$s===12) $art.=$arrow('M341 215Q300 253 225 245');
        if($s===6||$s===13) $art=$at(284,162,2.4,'<g transform="rotate(-8)">'.$wheel(false,$s*8).'</g><circle r="6" fill="#9c9b8b"/>').$arrow('M419 140q18 17 0 34');
        if($s===8||$s===9) $art=$at(224,36,2.05,$fig('m',$s===8?'back':'reach',$s===8?3:-2)).$at(370,174,.85,$cart(true,false));
        if($s===10) $art=$at(313,36,2.3,$fig('r','up',-2)).$at(117,147,.95,$fig('m','reach',2));
        if($s===16) $art=$at(160,94,1.55,$fig('m','back',3)).$at(345,113,1.42,$fig('p','',-2));
        if($s===19) $art='<circle cx="288" cy="150" r="108" fill="#f1bc73" opacity=".55"/>'.$at(286,45,2,$fig('p','up'));
        if($s===1) $art=$at(-110,-130,1.42,$art);
        if($s===2) $art.='<path d="M142 188l19-17 16 22z" fill="#bf5c4d"/>';
        if($s===3) $art.=$arrow('M518 268H456');
        if($s===7) $art.='<path d="M89 276h31m17 0h31" fill="none" stroke="#af4d37"/>';
        if($s===14) $art.='<path d="M426 222l-29 1" stroke="#af4d37" stroke-dasharray="4 5"/>';
        if($s===15) $art.=$arrow('M116 191q61-17 125 2');
        if($s===17) $art.=$arrow('M99 171H35');
        if($s===18) $art.='<path d="M407 51q42 4 72 31m-56-48q45 8 81 38" fill="none" stroke="#b87748"/>';
        if($s===20) $art.=$arrow('M337 231Q250 291 102 239');
    } elseif ($s===22||$s===23) {
        $art='<rect x="185" y="35" width="202" height="244" rx="3" fill="#edb86c"/><path d="M185 35l-74 37v226l74-19z" fill="#b48158"/><circle cx="135" cy="176" r="5" fill="#f0dbc1"/>';
        if($s===23) $art.=$at(275,106,1.45,$fig('j','reach')).$at(426,139,1.11,$fig('m','up',-2));
    } elseif ($s<=26||$s===34||$s===47||$s===66||($s>=76&&$s<=84)) {
        $removed=$s===34||$s===47||$s===66; $stand=$s<=80;
        $art=$at($s>=83?153-($s-83)*23:133,110,1.37,$cart($s>=82,$stand,$s===79?180:0,$removed));
        if($s!==24) $art.=$at(379,128,1.0,$fig('j',$s===81?'reach':'kneel',-2));
        if(in_array($s,[26,47,77,80,82,83,84],true)) $art.=$at(80-($s>=82?25:0),$s===26?159:132,1,$fig('m',$s===82?'both':($s>=83?'walk':'reach'),3));
        if(in_array($s,[26,77,84],true)) $art.=$at(491,175,.75,$fig('p','',-2));
        if($s===84) $art.=$at(457,126,1.1,$fig('r','',-3));
        if($s===66) $art.=$at(444,132,1.0,$fig('j','walk',-2));
        if($s===76) $art.='<path d="M204 224l31 2" stroke="#af4d37" stroke-width="4"/>';
        if($s===78) $art.='<path d="M357 200q-42 9-75 21" stroke="#af4d37" fill="none" stroke-dasharray="6 5"/>';
        if($s===79) $art.=$arrow('M210 230q-28 22 0 52');
        if($s===81) $art.=$arrow('M270 263h96');
        if($s===83) $art.=$arrow('M152 275H66');
    } elseif (($s>=27&&$s<=33&&$s!==29&&$s!==31)||($s>=67&&$s<=75)||$s===49||$s===50) {
        $out=match($s){30,32=>46,33=>81,67=>104,68=>58,default=>0};
        $on=!in_array($s,[49,50],true);
        $wx=227+$out; $washer=$s===30?385:($s===71?334:284);
        $showWasher=in_array($s,[27,28,30,71,72,73,74,75],true);
        $clip=match($s){27,75=>0,28,73=>-40,74=>-18,default=>null};
        $art='<path d="M27 67h112l18 24v111H27z" fill="#cfa171"/><path d="M72 257l25-95 28 95z" fill="#c5a677"/><path d="M133 143h218v27H133z" fill="#a5a9a5"/><circle cx="319" cy="156" r="5" fill="#5c5b51"/>';
        if($on) $art.='<rect x="'.($wx-33).'" y="58" width="66" height="202" rx="19" fill="#55524c"/><rect x="'.($wx-20).'" y="132" width="40" height="48" rx="8" fill="#cfa171"/><path d="M'.($wx-23).' 154h46" stroke="#d7ddcf" stroke-width="10"/>';
        if($showWasher) $art.='<rect x="'.$washer.'" y="126" width="13" height="62" rx="4" fill="#c3c4b8"/>';
        if($clip!==null) $art.=$at(319,107+$clip,1,'<path d="M0 48V3q0-16 17-13 20 8 6 19L13 34" fill="none" stroke="#4b6864" stroke-width="5"/>');
        if(in_array($s,[49,50],true)) $art.='<path d="M234 96v61m40-61v44m-57-44h257m-224 0 8 30h32" fill="none" stroke="#4b6864" stroke-width="7"/>';
        $a=match($s){
            28=>'M369 128V53',30,33=>'M383 159h105',68,71=>'M483 189H370',74=>'M376 86v64',default=>''
        };
        if($a!=='') $art.=$arrow($a);
        if($s===69) $art.='<path d="M184 99v116" stroke="#af4d37" stroke-width="4"/>';
        if($s===70) $art.='<ellipse cx="432" cy="93" rx="19" ry="11" fill="#a2aaa4"/><ellipse cx="432" cy="93" rx="8" ry="5" fill="#f3dbb7"/>';
        if($s===72) $art.=$arrow('M355 107l-31 42');
        if($s===75) $art.='<path d="M377 105l14-11m-5 25h19" stroke="#af4d37" fill="none"/>';
        if($s===50) $art=$at(-238,-125,1.85,$art);
        if($s===32) $art.='<path d="M305 83l38-8m-38 155 38 8" stroke="#efbb8c" stroke-width="13"/>';
    } elseif (in_array($s,[29,31,35,36,37,38,41,42,46,51,52,60,61,62,63,65],true)) {
        $art=$bench;
        if(in_array($s,[29,31,65],true)) {
            $art.='<path d="M178 182h151l26 22H156z" fill="#f4dda9"/><path d="M196 193h78q13 0 12-11-3-11-23-6l-37 12" fill="none" stroke="#4b6864" stroke-width="4"/>';
            if($s===65) $art.=$at(403,82,1.05,$fig('r','back',-3));
            if($s!==29) $art.='<ellipse cx="307" cy="189" rx="13" ry="9" fill="#a2aaa4"/><ellipse cx="307" cy="189" rx="6" ry="4" fill="#f2d8af"/>';
        } elseif(in_array($s,[36,37,38,41,42,46,51,52],true)) {
            $scale=$s===41||$s===42?1.64:1.28;
            $art.=$at(193,137,$scale,$wheel(true)).$at(367,137,$scale,$wheel());
            if($s===37) $art.=$at(459,87,1.08,$fig('j','back',-3));
            if($s===38) $art.='<path d="M132 74v124m295-124v124M130 75h17m-17 123h17m279-123h-17m17 123h-17" stroke="#a75439" fill="none"/>';
            if($s===36) $art.=$at(101,110,.9,$fig('m','reach',3)).$at(466,110,.9,$fig('r','reach',-3));
            if($s===42||$s===46) $art.=$arrow($s===42?'M159 69l24 49':'M132 174l49-29');
            if($s===51) $art.=$at(449,109,1,$fig('r','back',-3));
            if($s===52) $art.='<path d="M368 142l63-54m-83 43 75-62" stroke="#51706b" stroke-width="5"/>';
        } else {
            $art.=$at($s===62?303:283,$s===62?115:149,$s===63?1.95:1.2,$wheel($s===35,$s*14));
            if($s===35||$s===62) $art.=$at(423,77,1.17,$fig('j','back',-3));
            if($s===61) $art.='<path d="M237 233h95" stroke="#917354"/>';
            if($s===60) $art.='<path d="M399 60l-78 147h179z" fill="#f2bd6d" opacity=".35"/>';
        }
    } elseif (in_array($s,[53,54,55,56,57,58,59],true)) {
        $art=$s===57?$at(-124,-114,1.55,$press(58,true)):$press( max(0,($s-55)*20),$s>=57);
        if($s===53||$s===58) $art.=$at(89,152,1,$fig('m','reach',3));
        if($s===54) $art.=$at(474,155,1,$fig('j','back',-3));
        if($s===58) $art.=$at(467,160,.9,$fig('p','',-3));
        if(in_array($s,[56,59],true)) $art.=$arrow('M209 120h92');
    } elseif($s>=85) {
        $art=$flags().$at(207-($s-85)*11,130,1.0,$cart($s===85,false,$s*16));
        $art.=$at(130+($s-85)*11,128,1.2,$fig('m',$s===85?'walk':'up',3));
        if($s>=87) $art.=$at(455,142,1.14,$fig('r','up',-3)).$at(339,$s===87?145:177,.88,$fig('p','up'));
    } else {
        $who=match($s){39,44,45=>'r',40,48=>'p',default=>'m'};
        $art=$at(255,24,2.2,$fig($who,$s===43||$s===45||$s===64?'up':'',match($s){39,43,48=>2,44,45=>-3,default=>0}));
        if($s===44) $art.='<path d="M203 131l-64-17" stroke="#af4d37" stroke-dasharray="5 6"/>';
        if($s===48) $art.=$arrow('M399 128q24 33 0 62');
        if($s===43) $art.='<ellipse cx="391" cy="100" rx="31" ry="21" stroke="#a75439" stroke-dasharray="5 6" fill="none"/>';
        if($s===64) $art.=$at(388,133,.77,$flags());
    }
    $zeit=sprintf('%02d:%02d',intdiv($s,60),$s%60);
    return '<svg class="folge-skizze" width="100%" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 560 315" role="img" aria-label="Storyboard-Skizze '.$zeit.'"><defs><marker id="a'.$s.'" markerWidth="7" markerHeight="7" refX="5" refY="3" orient="auto"><path d="M0 0l6 3-6 3z" fill="#af4d37"/></marker></defs><rect width="560" height="315" rx="13" fill="#f6ebd9"/><g stroke="#493a33" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">'.$bg.str_replace('url(#a)','url(#a'.$s.')',$art).'</g><path d="M16 38V16h23m482 0h23v22M16 277v22h23m482 0h23v-22" fill="none" stroke="#a18166" stroke-width="1.5"/><rect x="25" y="24" width="63" height="24" rx="8" fill="#493a33"/><text x="56" y="41" text-anchor="middle" fill="#fff6e6" font-family="system-ui,sans-serif" font-size="15" font-weight="700">'.$zeit.'</text></svg>';
}
