<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Invesoft') }} - Sistema Empresarial</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))

            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */@layer theme{:root,:host{--font-sans:'Instrument Sans',ui-sans-serif,system-ui,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji";--font-serif:ui-serif,Georgia,Cambria,"Times New Roman",Times,serif;--font-mono:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace;--color-red-50:oklch(.971 .013 17.38);--color-red-100:oklch(.936 .032 17.717);--color-red-200:oklch(.885 .062 18.334);--color-red-300:oklch(.808 .114 19.571);--color-red-400:oklch(.704 .191 22.216);--color-red-500:oklch(.637 .237 25.331);--color-red-600:oklch(.577 .245 27.325);--color-red-700:oklch(.505 .213 27.518);--color-red-800:oklch(.444 .177 26.899);--color-red-900:oklch(.396 .141 25.723);--color-red-950:oklch(.258 .092 26.042);--color-orange-50:oklch(.98 .016 73.684);--color-orange-100:oklch(.954 .038 75.164);--color-orange-200:oklch(.901 .076 70.697);--color-orange-300:oklch(.837 .128 66.29);--color-orange-400:oklch(.75 .183 55.934);--color-orange-500:oklch(.705 .213 47.604);--color-orange-600:oklch(.646 .222 41.116);--color-orange-700:oklch(.553 .195 38.402);--color-orange-800:oklch(.47 .157 37.304);--color-orange-900:oklch(.408 .123 38.172);--color-orange-950:oklch(.266 .079 36.259);--color-amber-50:oklch(.987 .022 95.277);--color-amber-100:oklch(.962 .059 95.617);--color-amber-200:oklch(.924 .12 95.746);--color-amber-300:oklch(.879 .169 91.605);--color-amber-400:oklch(.828 .189 84.429);--color-amber-500:oklch(.769 .188 70.08);--color-amber-600:oklch(.666 .179 58.318);--color-amber-700:oklch(.555 .163 48.998);--color-amber-800:oklch(.473 .137 46.201);--color-amber-900:oklch(.414 .112 45.904);--color-amber-950:oklch(.279 .077 45.635);--color-yellow-50:oklch(.987 .026 102.212);--color-yellow-100:oklch(.973 .071 103.193);--color-yellow-200:oklch(.945 .129 101.54);--color-yellow-300:oklch(.905 .182 98.111);--color-yellow-400:oklch(.852 .199 91.936);--color-yellow-500:oklch(.795 .184 86.047);--color-yellow-600:oklch(.681 .162 75.834);--color-yellow-700:oklch(.554 .135 66.442);--color-yellow-800:oklch(.476 .114 61.907);--color-yellow-900:oklch(.421 .095 57.708);--color-yellow-950:oklch(.286 .066 53.813);--color-lime-50:oklch(.986 .031 120.757);--color-lime-100:oklch(.967 .067 122.328);--color-lime-200:oklch(.938 .127 124.321);--color-lime-300:oklch(.897 .196 126.665);--color-lime-400:oklch(.841 .238 128.85);--color-lime-500:oklch(.768 .233 130.85);--color-lime-600:oklch(.648 .2 131.684);--color-lime-700:oklch(.532 .157 131.589);--color-lime-800:oklch(.453 .124 130.933);--color-lime-900:oklch(.405 .101 131.063);--color-lime-950:oklch(.274 .072 132.109);--color-green-50:oklch(.982 .018 155.826);--color-green-100:oklch(.962 .044 156.743);--color-green-200:oklch(.925 .084 155.995);--color-green-300:oklch(.871 .15 154.449);--color-green-400:oklch(.792 .209 151.711);--color-green-500:oklch(.723 .219 149.579);--color-green-600:oklch(.627 .194 149.214);--color-green-700:oklch(.527 .154 150.069);--color-green-800:oklch(.448 .119 151.328);--color-green-900:oklch(.393 .095 152.535);--color-green-950:oklch(.266 .065 152.934);--color-emerald-50:oklch(.979 .021 166.113);--color-emerald-100:oklch(.95 .052 163.051);--color-emerald-200:oklch(.905 .093 164.15);--color-emerald-300:oklch(.845 .143 164.978);--color-emerald-400:oklch(.765 .177 163.223);--color-emerald-500:oklch(.696 .17 162.48);--color-emerald-600:oklch(.596 .145 163.225);--color-emerald-700:oklch(.508 .118 165.612);--color-emerald-800:oklch(.432 .095 166.913);--color-emerald-900:oklch(.378 .077 168.94);--color-emerald-950:oklch(.262 .051 172.552);--color-teal-50:oklch(.984 .014 180.72);--color-teal-100:oklch(.953 .051 180.801);--color-teal-200:oklch(.91 .096 180.426);--color-teal-300:oklch(.855 .138 181.071);--color-teal-400:oklch(.777 .152 181.912);--color-teal-500:oklch(.704 .14 182.503);--color-teal-600:oklch(.6 .118 184.704);--color-teal-700:oklch(.511 .096 186.391);--color-teal-800:oklch(.437 .078 188.216);--color-teal-900:oklch(.386 .063 188.416);--color-teal-950:oklch(.277 .046 192.524);--color-cyan-50:oklch(.984 .019 200.873);--color-cyan-100:oklch(.956 .045 203.388);--color-cyan-200:oklch(.917 .08 205.041);--color-cyan-300:oklch(.865 .127 207.078);--color-cyan-400:oklch(.789 .154 211.53);--color-cyan-500:oklch(.715 .143 215.221);--color-cyan-600:oklch(.609 .126 221.723);--color-cyan-700:oklch(.52 .105 223.128);--color-cyan-800:oklch(.45 .085 224.283);--color-cyan-900:oklch(.398 .07 227.392);--color-cyan-950:oklch(.302 .056 229.695);--color-sky-50:oklch(.977 .013 236.62);--color-sky-100:oklch(.951 .026 236.824);--color-sky-200:oklch(.901 .058 230.902);--color-sky-300:oklch(.828 .111 230.318);--color-sky-400:oklch(.746 .16 232.661);--color-sky-500:oklch(.685 .169 237.323);--color-sky-600:oklch(.588 .158 241.966);--color-sky-700:oklch(.5 .134 242.749);--color-sky-800:oklch(.443 .11 240.79);--color-sky-900:oklch(.391 .09 240.876);--color-sky-950:oklch(.293 .066 243.157);--color-blue-50:oklch(.97 .014 254.604);--color-blue-100:oklch(.932 .032 255.585);--color-blue-200:oklch(.882 .059 254.128);--color-blue-300:oklch(.809 .105 251.813);--color-blue-400:oklch(.707 .165 254.624);--color-blue-500:oklch(.623 .214 259.815);--color-blue-600:oklch(.546 .245 262.881);--color-blue-700:oklch(.488 .243 264.376);--color-blue-800:oklch(.424 .199 265.638);--color-blue-900:oklch(.379 .146 265.522);--color-blue-950:oklch(.282 .091 267.935);--color-indigo-50:oklch(.962 .018 272.314);--color-indigo-100:oklch(.93 .034 272.788);--color-indigo-200:oklch(.87 .065 274.039);--color-indigo-300:oklch(.785 .115 274.713);--color-indigo-400:oklch(.673 .182 276.935);--color-indigo-500:oklch(.585 .233 277.117);--color-indigo-600:oklch(.511 .262 276.966);--color-indigo-700:oklch(.457 .24 277.023);--color-indigo-800:oklch(.398 .195 277.366);--color-indigo-900:oklch(.359 .144 278.697);--color-indigo-950:oklch(.257 .09 281.288);--color-violet-50:oklch(.969 .016 293.756);--color-violet-100:oklch(.943 .029 294.588);--color-violet-200:oklch(.894 .057 293.283);--color-violet-300:oklch(.811 .111 293.571);--color-violet-400:oklch(.702 .183 293.541);--color-violet-500:oklch(.606 .25 292.717);--color-violet-600:oklch(.541 .281 293.009);--color-violet-700:oklch(.491 .27 292.581);--color-violet-800:oklch(.432 .232 292.759);--color-violet-900:oklch(.38 .189 293.745);--color-violet-950:oklch(.283 .141 291.089);--color-purple-50:oklch(.977 .014 308.299);--color-purple-100:oklch(.946 .033 307.174);--color-purple-200:oklch(.902 .063 306.703);--color-purple-300:oklch(.827 .119 306.383);--color-purple-400:oklch(.714 .203 305.504);--color-purple-500:oklch(.627 .265 303.9);--color-purple-600:oklch(.558 .288 302.321);--color-purple-700:oklch(.496 .265 301.924);--color-purple-800:oklch(.438 .218 303.724);--color-purple-900:oklch(.381 .176 304.987);--color-purple-950:oklch(.291 .149 302.717);--color-fuchsia-50:oklch(.977 .017 320.058);--color-fuchsia-100:oklch(.952 .037 318.852);--color-fuchsia-200:oklch(.903 .076 319.62);--color-fuchsia-300:oklch(.833 .145 321.434);--color-fuchsia-400:oklch(.74 .238 322.16);--color-fuchsia-500:oklch(.667 .295 322.15);--color-fuchsia-600:oklch(.591 .293 322.896);--color-fuchsia-700:oklch(.518 .253 323.949);--color-fuchsia-800:oklch(.452 .211 324.591);--color-fuchsia-900:oklch(.401 .17 325.612);--color-fuchsia-950:oklch(.293 .136 325.661);--color-pink-50:oklch(.971 .014 343.198);--color-pink-100:oklch(.948 .028 342.258);--color-pink-200:oklch(.899 .061 343.231);--color-pink-300:oklch(.823 .12 346.018);--color-pink-400:oklch(.718 .202 349.761);--color-pink-500:oklch(.656 .241 354.308);--color-pink-600:oklch(.592 .249 .584);--color-pink-700:oklch(.525 .223 3.958);--color-pink-800:oklch(.459 .187 3.815);--color-pink-900:oklch(.408 .153 2.432);--color-pink-950:oklch(.284 .109 3.907);--color-rose-50:oklch(.969 .015 12.422);--color-rose-100:oklch(.941 .03 12.58);--color-rose-200:oklch(.892 .058 10.001);--color-rose-300:oklch(.81 .117 11.638);--color-rose-400:oklch(.712 .194 13.428);--color-rose-500:oklch(.645 .246 16.439);--color-rose-600:oklch(.586 .253 17.585);--color-rose-700:oklch(.514 .222 16.935);--color-rose-800:oklch(.455 .188 13.697);--color-rose-900:oklch(.41 .159 10.272);--color-rose-950:oklch(.271 .105 12.094);--color-slate-50:oklch(.984 .003 247.858);--color-slate-100:oklch(.968 .007 247.896);--color-slate-200:oklch(.929 .013 255.508);--color-slate-300:oklch(.869 .022 252.894);--color-slate-400:oklch(.704 .04 256.788);--color-slate-500:oklch(.554 .046 257.417);--color-slate-600:oklch(.446 .043 257.281);--color-slate-700:oklch(.372 .044 257.287);--color-slate-800:oklch(.279 .041 260.031);--color-slate-900:oklch(.208 .042 265.755);--color-slate-950:oklch(.129 .042 264.695);--color-gray-50:oklch(.985 .002 247.839);--color-gray-100:oklch(.967 .003 264.542);--color-gray-200:oklch(.928 .006 264.531);--color-gray-300:oklch(.872 .01 258.338);--color-gray-400:oklch(.707 .022 261.325);--color-gray-500:oklch(.551 .027 264.364);--color-gray-600:oklch(.446 .03 256.802);--color-gray-700:oklch(.373 .034 259.733);--color-gray-800:oklch(.278 .033 256.848);--color-gray-900:oklch(.21 .034 264.665);--color-gray-950:oklch(.13 .028 261.692);--color-zinc-50:oklch(.985 0 0);--color-zinc-100:oklch(.967 .001 286.375);--color-zinc-200:oklch(.92 .004 286.32);--color-zinc-300:oklch(.871 .006 286.286);--color-zinc-400:oklch(.705 .015 286.067);--color-zinc-500:oklch(.552 .016 285.938);--color-zinc-600:oklch(.442 .017 285.786);--color-zinc-700:oklch(.37 .013 285.805);--color-zinc-800:oklch(.274 .006 286.033);--color-zinc-900:oklch(.21 .006 285.885);--color-zinc-950:oklch(.141 .005 285.823);--color-neutral-50:oklch(.985 0 0);--color-neutral-100:oklch(.97 0 0);--color-neutral-200:oklch(.922 0 0);--color-neutral-300:oklch(.87 0 0);--color-neutral-400:oklch(.708 0 0);--color-neutral-500:oklch(.556 0 0);--color-neutral-600:oklch(.439 0 0);--color-neutral-700:oklch(.371 0 0);--color-neutral-800:oklch(.269 0 0);--color-neutral-900:oklch(.205 0 0);--color-neutral-950:oklch(.145 0 0);--color-stone-50:oklch(.985 .001 106.423);--color-stone-100:oklch(.97 .001 106.424);--color-stone-200:oklch(.923 .003 48.717);--color-stone-300:oklch(.869 .005 56.366);--color-stone-400:oklch(.709 .01 56.259);--color-stone-500:oklch(.553 .013 58.071);--color-stone-600:oklch(.444 .011 73.639);--color-stone-700:oklch(.374 .01 67.558);--color-stone-800:oklch(.268 .007 34.298);--color-stone-900:oklch(.216 .006 56.043);--color-stone-950:oklch(.147 .004 49.25);--color-black:#000;--color-white:#fff;--spacing:.25rem;--breakpoint-sm:40rem;--breakpoint-md:48rem;--breakpoint-lg:64rem;--breakpoint-xl:80rem;--breakpoint-2xl:96rem;--container-3xs:16rem;--container-2xs:18rem;--container-xs:20rem;--container-sm:24rem;--container-md:28rem;--container-lg:32rem;--container-xl:36rem;--container-2xl:42rem;--container-3xl:48rem;--container-4xl:56rem;--container-5xl:64rem;--container-6xl:72rem;--container-7xl:80rem;--text-xs:.75rem;--text-xs--line-height:calc(1/.75);--text-sm:.875rem;--text-sm--line-height:calc(1.25/.875);--text-base:1rem;--text-base--line-height: 1.5 ;--text-lg:1.125rem;--text-lg--line-height:calc(1.75/1.125);--text-xl:1.25rem;--text-xl--line-height:calc(1.75/1.25);--text-2xl:1.5rem;--text-2xl--line-height:calc(2/1.5);--text-3xl:1.875rem;--text-3xl--line-height: 1.2 ;--text-4xl:2.25rem;--text-4xl--line-height:calc(2.5/2.25);--text-5xl:3rem;--text-5xl--line-height:1;--text-6xl:3.75rem;--text-6xl--line-height:1;--text-7xl:4.5rem;--text-7xl--line-height:1;--text-8xl:6rem;--text-8xl--line-height:1;--text-9xl:8rem;--text-9xl--line-height:1;--font-weight-thin:100;--font-weight-extralight:200;--font-weight-light:300;--font-weight-normal:400;--font-weight-medium:500;--font-weight-semibold:600;--font-weight-bold:700;--font-weight-extrabold:800;--font-weight-black:900;--tracking-tighter:-.05em;--tracking-tight:-.025em;--tracking-normal:0em;--tracking-wide:.025em;--tracking-wider:.05em;--tracking-widest:.1em;--leading-tight:1.25;--leading-snug:1.375;--leading-normal:1.5;--leading-relaxed:1.625;--leading-loose:2;--radius-xs:.125rem;--radius-sm:.25rem;--radius-md:.375rem;--radius-lg:.5rem;--radius-xl:.75rem;--radius-2xl:1rem;--radius-3xl:1.5rem;--radius-4xl:2rem;--shadow-2xs:0 1px #0000000d;--shadow-xs:0 1px 2px 0 #0000000d;--shadow-sm:0 1px 3px 0 #0000001a,0 1px 2px -1px #0000001a;--shadow-md:0 4px 6px -1px #0000001a,0 2px 4px -2px #0000001a;--shadow-lg:0 10px 15px -3px #0000001a,0 4px 6px -4px #0000001a;--shadow-xl:0 20px 25px -5px #0000001a,0 8px 10px -6px #0000001a;--shadow-2xl:0 25px 50px -12px #00000040;--inset-shadow-2xs:inset 0 1px #0000000d;--inset-shadow-xs:inset 0 1px 1px #0000000d;--inset-shadow-sm:inset 0 2px 4px #0000000d;--drop-shadow-xs:0 1px 1px #0000000d;--drop-shadow-sm:0 1px 2px #00000026;--drop-shadow-md:0 3px 3px #0000001f;--drop-shadow-lg:0 4px 4px #00000026;--drop-shadow-xl:0 9px 7px #0000001a;--drop-shadow-2xl:0 25px 25px #00000026;--ease-in:cubic-bezier(.4,0,1,1);--ease-out:cubic-bezier(0,0,.2,1);--ease-in-out:cubic-bezier(.4,0,.2,1);--animate-spin:spin 1s linear infinite;--animate-ping:ping 1s cubic-bezier(0,0,.2,1)infinite;--animate-pulse:pulse 2s cubic-bezier(.4,0,.6,1)infinite;--animate-bounce:bounce 1s infinite;--blur-xs:4px;--blur-sm:8px;--blur-md:12px;--blur-lg:16px;--blur-xl:24px;--blur-2xl:40px;--blur-3xl:64px;--perspective-dramatic:100px;--perspective-near:300px;--perspective-normal:500px;--perspective-midrange:800px;--perspective-distant:1200px;--aspect-video:16/9;--default-transition-duration:.15s;--default-transition-timing-function:cubic-bezier(.4,0,.2,1);--default-font-family:var(--font-sans);--default-font-feature-settings:var(--font-sans--font-feature-settings);--default-font-variation-settings:var(--font-sans--font-variation-settings);--default-mono-font-family:var(--font-mono);--default-mono-font-feature-settings:var(--font-mono--font-feature-settings);--default-mono-font-variation-settings:var(--font-mono--font-variation-settings)}}@layer base{*,:after,:before,::backdrop{box-sizing:border-box;border:0 solid;margin:0;padding:0}::file-selector-button{box-sizing:border-box;border:0 solid;margin:0;padding:0}html,:host{-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;line-height:1.5;font-family:var(--default-font-family,ui-sans-serif,system-ui,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji");font-feature-settings:var(--default-font-feature-settings,normal);font-variation-settings:var(--default-font-variation-settings,normal);-webkit-tap-highlight-color:transparent}body{line-height:inherit}hr{height:0;color:inherit;border-top-width:1px}abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}a{color:inherit;-webkit-text-decoration:inherit;text-decoration:inherit}b,strong{font-weight:bolder}code,kbd,samp,pre{font-family:var(--default-mono-font-family,ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace);font-feature-settings:var(--default-mono-font-feature-settings,normal);font-variation-settings:var(--default-mono-font-variation-settings,normal);font-size:1em}small{font-size:80%}sub,sup{vertical-align:baseline;font-size:75%;line-height:0;position:relative}sub{bottom:-.25em}sup{top:-.5em}table{text-indent:0;border-color:inherit;border-collapse:collapse}:-moz-focusring{outline:auto}progress{vertical-align:baseline}summary{display:list-item}ol,ul,menu{list-style:none}img,svg,video,canvas,audio,iframe,embed,object{vertical-align:middle;display:block}img,video{max-width:100%;height:auto}button,input,select,optgroup,textarea{font:inherit;font-feature-settings:inherit;font-variation-settings:inherit;letter-spacing:inherit;color:inherit;opacity:1;background-color:#0000;border-radius:0}::file-selector-button{font:inherit;font-feature-settings:inherit;font-variation-settings:inherit;letter-spacing:inherit;color:inherit;opacity:1;background-color:#0000;border-radius:0}:where(select:is([multiple],[size])) optgroup{font-weight:bolder}:where(select:is([multiple],[size])) optgroup option{padding-inline-start:20px}::file-selector-button{margin-inline-end:4px}::placeholder{opacity:1;color:color-mix(in oklab,currentColor 50%,transparent)}textarea{resize:vertical}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-date-and-time-value{min-height:1lh;text-align:inherit}::-webkit-datetime-edit{display:inline-flex}::-webkit-datetime-edit-fields-wrapper{padding:0}::-webkit-datetime-edit{padding-block:0}::-webkit-datetime-edit-year-field{padding-block:0}::-webkit-datetime-edit-month-field{padding-block:0}::-webkit-datetime-edit-day-field{padding-block:0}::-webkit-datetime-edit-hour-field{padding-block:0}::-webkit-datetime-edit-minute-field{padding-block:0}::-webkit-datetime-edit-second-field{padding-block:0}::-webkit-datetime-edit-millisecond-field{padding-block:0}::-webkit-datetime-edit-meridiem-field{padding-block:0}:-moz-ui-invalid{box-shadow:none}button,input:where([type=button],[type=reset],[type=submit]){-webkit-appearance:button;-moz-appearance:button;appearance:button}::file-selector-button{-webkit-appearance:button;-moz-appearance:button;appearance:button}::-webkit-inner-spin-button{height:auto}::-webkit-outer-spin-button{height:auto}[hidden]:where(:not([hidden=until-found])){display:none!important}}@layer components;@layer utilities{.absolute{position:absolute}.relative{position:relative}.inset-0{inset:calc(var(--spacing)*0)}.mb-3{margin-bottom:calc(var(--spacing)*3)}.mb-4{margin-bottom:calc(var(--spacing)*4)}.mb-6{margin-bottom:calc(var(--spacing)*6)}.mb-8{margin-bottom:calc(var(--spacing)*8)}.mb-12{margin-bottom:calc(var(--spacing)*12)}.mt-4{margin-top:calc(var(--spacing)*4)}.mt-8{margin-top:calc(var(--spacing)*8)}.flex{display:flex}.grid{display:grid}.hidden{display:none}.w-full{width:100%}.max-w-6xl{max-width:72rem}.gap-4{gap:calc(var(--spacing)*4)}.gap-6{gap:calc(var(--spacing)*6)}.gap-8{gap:calc(var(--spacing)*8)}.px-4{padding-left:calc(var(--spacing)*4);padding-right:calc(var(--spacing)*4)}.px-6{padding-left:calc(var(--spacing)*6);padding-right:calc(var(--spacing)*6)}.py-6{padding-top:calc(var(--spacing)*6);padding-bottom:calc(var(--spacing)*6)}.py-8{padding-top:calc(var(--spacing)*8);padding-bottom:calc(var(--spacing)*8)}.py-12{padding-top:calc(var(--spacing)*12);padding-bottom:calc(var(--spacing)*12)}.py-16{padding-top:calc(var(--spacing)*16);padding-bottom:calc(var(--spacing)*16)}.py-20{padding-top:calc(var(--spacing)*20);padding-bottom:calc(var(--spacing)*20)}.py-24{padding-top:calc(var(--spacing)*24);padding-bottom:calc(var(--spacing)*24)}.text-center{text-align:center}.text-sm{font-size:var(--text-sm);line-height:var(--tw-leading,var(--text-sm--line-height))}.text-base{font-size:var(--text-base);line-height:var(--tw-leading,var(--text-base--line-height))}.text-lg{font-size:var(--text-lg);line-height:var(--tw-leading,var(--text-lg--line-height))}.text-2xl{font-size:var(--text-2xl);line-height:var(--tw-leading,var(--text-2xl--line-height))}.text-3xl{font-size:var(--text-3xl);line-height:var(--tw-leading,var(--text-3xl--line-height))}.text-4xl{font-size:var(--text-4xl);line-height:var(--tw-leading,var(--text-4xl--line-height))}.text-5xl{font-size:var(--text-5xl);line-height:var(--tw-leading,var(--text-5xl--line-height))}.font-bold{--tw-font-weight:var(--font-weight-bold);font-weight:var(--font-weight-bold)}.font-semibold{--tw-font-weight:var(--font-weight-semibold);font-weight:var(--font-weight-semibold)}.font-medium{--tw-font-weight:var(--font-weight-medium);font-weight:var(--font-weight-medium)}.leading-tight{--tw-leading:var(--leading-tight);line-height:var(--leading-tight)}.leading-relaxed{--tw-leading:var(--leading-relaxed);line-height:var(--leading-relaxed)}.text-white{color:var(--color-white)}.text-\[\#EDEDEC\]{color:#ededec}.text-\[\#A1A09A\]{color:#a1a09a}.text-\[\#FF6B00\]{color:#ff6b00}.bg-\[\#0a0a0a\]{background-color:#0a0a0a}.bg-\[\#161615\]{background-color:#161615}.bg-\[\#1D1D1A\]{background-color:#1d1d1a}.bg-gradient-to-r{background-image:linear-gradient(to right,var(--tw-gradient-stops))}.from-\[\#FF6B00\]{--tw-gradient-from:#ff6b00 var(--tw-gradient-from-position);--tw-gradient-to:rgb(255 107 0 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}.to-transparent{--tw-gradient-to:transparent var(--tw-gradient-to-position)}.rounded-lg{border-radius:var(--radius-lg)}.rounded-xl{border-radius:var(--radius-xl)}.border{border-style:var(--tw-border-style);border-width:1px}.border-\[\#3E3E3A\]{border-color:#3e3e3a}.shadow-lg{--tw-shadow:0 10px 15px -3px #0000001a,0 4px 6px -4px #0000001a;box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.transition-all{transition-property:all;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration))}.duration-300{--tw-duration:.3s;transition-duration:.3s}.duration-500{--tw-duration:.5s;transition-duration:.5s}.hover\:border-\[\#FF6B00\]:hover{border-color:#ff6b00}.hover\:scale-105:hover{--tw-scale-x:1.05;--tw-scale-y:1.05;transform:var(--tw-rotate-x) var(--tw-rotate-y) var(--tw-rotate-z) var(--tw-skew-x) var(--tw-skew-y) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.hover\:shadow-\[\#FF6B00\]\/30:hover{--tw-shadow-color:#ff6b0030;--tw-shadow:0 10px 15px -3px var(--tw-shadow-color),0 4px 6px -4px var(--tw-shadow-color);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.opacity-0{opacity:0}.opacity-100{opacity:1}.flex-col{flex-direction:column}.flex-col-reverse{flex-direction:column-reverse}.items-center{align-items:center}.justify-center{justify-content:center}.justify-between{justify-content:space-between}.transition-opacity{transition-property:opacity;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration))}.starting\:opacity-0{opacity:0}@media (width>=40rem){.sm\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}.sm\:text-xl{font-size:var(--text-xl);line-height:var(--tw-leading,var(--text-xl--line-height))}}@media (width>=64rem){.lg\:grid-cols-5{grid-template-columns:repeat(5,minmax(0,1fr))}.lg\:text-6xl{font-size:var(--text-6xl);line-height:var(--tw-leading,var(--text-6xl--line-height))}.lg\:px-0{padding-left:0;padding-right:0}}}@keyframes fadeIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}@keyframes fadeInUp{from{opacity:0;transform:translateY(40px)}to{opacity:1;transform:translateY(0)}}@keyframes glow{0%,100%{box-shadow:0 0 10px rgba(255,107,0,0)}50%{box-shadow:0 0 20px rgba(255,107,0,.3)}}.animate-fadeIn{animation:fadeIn .6s ease-out}.animate-fadeInUp{animation:fadeInUp .8s ease-out}
            </style>
        @endif

        @if (!file_exists(public_path('build/manifest.json')) && !file_exists(public_path('hot')))
            <script src="https://cdn.tailwindcss.com"></script>
        @endif

        <style>
            @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
            @keyframes fadeInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
            @keyframes slideInLeft { from { opacity: 0; transform: translateX(-40px); } to { opacity: 1; transform: translateX(0); } }
            @keyframes slideInRight { from { opacity: 0; transform: translateX(40px); } to { opacity: 1; transform: translateX(0); } }
            @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
            @keyframes glow { 0%, 100% { box-shadow: 0 0 10px rgba(255,107,0,0); } 50% { box-shadow: 0 0 20px rgba(255,107,0,.3); } }
            @keyframes shimmer { 0% { background-position: -1000px 0; } 100% { background-position: 1000px 0; } }
            @keyframes floatDot { 0% { transform: translate(0, 0) scale(1); opacity: 0.15; } 50% { opacity: 0.25; } 100% { transform: translate(var(--tx), var(--ty)) scale(0.8); opacity: 0.1; } }

            .animate-fadeIn { animation: fadeIn 0.6s ease-out forwards; }
            .animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }
            .animate-slideInLeft { animation: slideInLeft 0.8s ease-out forwards; }
            .animate-slideInRight { animation: slideInRight 0.8s ease-out forwards; }
            .animate-float { animation: float 3s ease-in-out infinite; }
            .hover\:animate-glow:hover { animation: glow 2s ease-in-out infinite; }

            .delay-100 { animation-delay: 0.1s; }
            .delay-200 { animation-delay: 0.2s; }
            .delay-300 { animation-delay: 0.3s; }
            .delay-400 { animation-delay: 0.4s; }
            .delay-500 { animation-delay: 0.5s; }
            .delay-600 { animation-delay: 0.6s; }

            .gradient-text { background: linear-gradient(135deg, #FF6B00 0%, #EDEDEC 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }

            body { background-color: #0a0a0a; color: #EDEDEC; font-family: 'Instrument Sans', system-ui, sans-serif; overflow-x: hidden; }

            .card-hover { transition: all 0.3s ease; }
            .card-hover:hover { transform: translateY(-10px); border-color: #FF6B00; box-shadow: 0 0 30px rgba(255, 107, 0, 0.2); }

            .glow-border { border-color: #3E3E3A; transition: all 0.3s ease; }
            .glow-border:hover { border-color: #FF6B00; box-shadow: 0 0 20px rgba(255, 107, 0, 0.15); }

            .background-dots { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 1; overflow: hidden; }
            .dot { position: absolute; width: 2px; height: 2px; background-color: rgba(139, 139, 139, 0.3); border-radius: 50%; }

            .icon-svg { display: inline-block; width: 48px; height: 48px; stroke: #FF6B00; fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; }
            .icon-checkmark { display: inline-block; width: 24px; height: 24px; margin-right: 8px; }
        </style>
    </head>

    <body class="bg-[#0a0a0a]">
        <!-- Background Animated Dots -->
        <div class="background-dots" id="backgroundDots"></div>
        <!-- Encabezado de navegación -->
        <header class="fixed top-0 w-full z-50 bg-[#0a0a0a] bg-opacity-95 backdrop-blur-sm border-b border-[#3E3E3A]">
            <nav class="max-w-6xl mx-auto px-4 md:px-6 py-6 flex items-center justify-between">
                <div class="text-2xl font-bold text-white">
                    <span class="text-[#FF6B00]">Inve</span>soft
                </div>
                @if (Route::has('login'))
                    <div class="flex items-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-4 py-2 text-sm text-white border border-[#3E3E3A] rounded-lg hover:border-[#FF6B00] transition-colors">
                                Panel
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm text-white border border-[#3E3E3A] rounded-lg hover:border-[#FF6B00] transition-colors">
                                Ingresar
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 text-sm text-white bg-[#FF6B00] rounded-lg hover:bg-[#E55A00] transition-colors">
                                    Registrarse
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </nav>
        </header>

        <!-- Sección principal -->
        <section class="pt-40 pb-32 px-4 md:px-6 overflow-hidden relative">
            <!-- Background gradient -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#FF6B00]/10 to-transparent opacity-50"></div>

            <div class="max-w-6xl mx-auto relative z-10">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <!-- Text Content -->
                    <div class="animate-fadeIn">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">
                            Invesoft, sistema integral de <span class="gradient-text">control de inventarios</span>
                        </h1>
                        <p class="text-base md:text-lg text-[#A1A09A] mb-8 leading-relaxed">
                            Gestiona tu inventario, compras y auditoría en una sola plataforma. Segura, moderna y escalable para empresas de cualquier tamaño.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-8 py-3 text-white font-semibold bg-[#FF6B00] rounded-lg hover:bg-[#E55A00] transition-all transform hover:scale-105 shadow-lg">
                                    Comenzar Ahora
                                </a>
                            @endif
                            <a href="#features" class="px-8 py-3 text-[#FF6B00] font-semibold border border-[#FF6B00] rounded-lg hover:bg-[#FF6B00]/10 transition-all">
                                Conocer Más
                            </a>
                        </div>
                    </div>

                    <!-- Visual Element -->
                    <div class="hidden lg:flex items-center justify-center animate-float">
                        <div class="relative w-full max-w-sm">
                            <div class="absolute inset-0 bg-gradient-to-r from-[#FF6B00] to-transparent rounded-3xl blur-3xl opacity-20"></div>
                            <div class="relative bg-[#1D1D1A] border border-[#3E3E3A] rounded-3xl p-8 backdrop-blur-sm">
                                <div class="space-y-4">
                                    <div class="h-3 bg-[#3E3E3A] rounded w-3/4"></div>
                                    <div class="h-2 bg-[#3E3E3A] rounded w-full"></div>
                                    <div class="h-2 bg-[#3E3E3A] rounded w-5/6"></div>
                                    <div class="pt-4 border-t border-[#3E3E3A]">
                                        <div class="flex gap-4 mt-4">
                                            <div class="flex-1 h-12 bg-[#FF6B00]/20 rounded border border-[#FF6B00]/40"></div>
                                            <div class="flex-1 h-12 bg-[#3E3E3A] rounded"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección de módulos -->
        <section id="features" class="py-32 px-4 md:px-6 border-t border-[#3E3E3A]">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16 animate-fadeIn">
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4">
                        Módulos Principales
                    </h2>
                    <p class="text-base md:text-lg text-[#A1A09A] max-w-2xl mx-auto">
                        Todo lo que necesitas para gestionar tu negocio en una plataforma integrada
                    </p>
                </div>

                <!-- Feature Cards Grid -->
                <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-6">
                    <!-- Tarjeta 1: Inventario -->
                    <div class="card-hover glow-border border rounded-xl p-6 bg-[#161615]/50 backdrop-blur-sm animate-fadeInUp delay-100">
                        <svg class="icon-svg mb-3" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <rect x="8" y="10" width="32" height="28" rx="2"/>
                            <line x1="8" y1="16" x2="40" y2="16"/>
                            <line x1="14" y1="22" x2="14" y2="32"/>
                            <line x1="24" y1="22" x2="24" y2="32"/>
                            <line x1="34" y1="22" x2="34" y2="32"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-white mb-2">Gestión de Inventario</h3>
                        <p class="text-sm text-[#A1A09A]">Control completo de productos, stock y categorías en tiempo real</p>
                    </div>

                    <!-- Tarjeta 2: Compras -->
                    <div class="card-hover glow-border border rounded-xl p-6 bg-[#161615]/50 backdrop-blur-sm animate-fadeInUp delay-200">
                        <svg class="icon-svg mb-3" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 14h2l4 24h22l4-24h2M14 18v14M24 18v14M34 18v14M18 12h12c1 0 1.5-1 1.5-2s-0.5-2-1.5-2h-12c-1 0-1.5 1-1.5 2s0.5 2 1.5 2"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-white mb-2">Órdenes de Compra</h3>
                        <p class="text-sm text-[#A1A09A]">Seguimiento de compras, proveedores y estados de pedidos</p>
                    </div>

                    <!-- Tarjeta 3: Usuarios -->
                    <div class="card-hover glow-border border rounded-xl p-6 bg-[#161615]/50 backdrop-blur-sm animate-fadeInUp delay-300">
                        <svg class="icon-svg mb-3" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="16" cy="12" r="5"/>
                            <path d="M8 24c0-4.4 3.6-8 8-8s8 3.6 8 8"/>
                            <circle cx="32" cy="12" r="5"/>
                            <path d="M24 24c0-4.4 3.6-8 8-8s8 3.6 8 8"/>
                            <path d="M8 36h32c0-6-5-12-16-12s-16 6-16 12"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-white mb-2">Gestión de Usuarios</h3>
                        <p class="text-sm text-[#A1A09A]">Control de acceso, roles y permisos granulares</p>
                    </div>

                    <!-- Tarjeta 4: Auditoría -->
                    <div class="card-hover glow-border border rounded-xl p-6 bg-[#161615]/50 backdrop-blur-sm animate-fadeInUp delay-400">
                        <svg class="icon-svg mb-3" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <rect x="10" y="8" width="24" height="32" rx="1"/>
                            <line x1="16" y1="14" x2="28" y2="14"/>
                            <line x1="16" y1="20" x2="28" y2="20"/>
                            <line x1="16" y1="26" x2="28" y2="26"/>
                            <line x1="16" y1="32" x2="24" y2="32"/>
                            <line x1="10" y1="6" x2="12" y2="4"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-white mb-2">Auditoría Completa</h3>
                        <p class="text-sm text-[#A1A09A]">Registro de todas las operaciones y cambios en el sistema</p>
                    </div>

                    <!-- Tarjeta 5: Seguridad -->
                    <div class="card-hover glow-border border rounded-xl p-6 bg-[#161615]/50 backdrop-blur-sm animate-fadeInUp delay-500">
                        <svg class="icon-svg mb-3" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <path d="M24 4l14 6v10c0 12-14 16-14 16s-14-4-14-16v-10z"/>
                            <circle cx="24" cy="26" r="4"/>
                            <line x1="24" y1="30" x2="24" y2="36"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-white mb-2">Seguridad</h3>
                        <p class="text-sm text-[#A1A09A]">Autenticación segura y protección de datos empresariales</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección de beneficios -->
        <section class="py-32 px-4 md:px-6 bg-[#161615]/50 border-t border-b border-[#3E3E3A]">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16 animate-fadeIn">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                        Beneficios para tu Empresa
                    </h2>
                </div>

                <div class="grid sm:grid-cols-2 gap-8">
                    <div class="flex gap-4 animate-slideInLeft">
                        <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg bg-[#FF6B00]/20 border border-[#FF6B00]/40">
                            <svg class="icon-checkmark" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <polyline points="20 6 9 17 4 12" stroke="#FF6B00" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white mb-2">Automatización de Procesos</h3>
                            <p class="text-[#A1A09A]">Reduce operaciones manuales y aumenta la eficiencia operativa</p>
                        </div>
                    </div>

                    <div class="flex gap-4 animate-slideInRight">
                        <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg bg-[#FF6B00]/20 border border-[#FF6B00]/40">
                            <svg class="icon-checkmark" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <polyline points="20 6 9 17 4 12" stroke="#FF6B00" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white mb-2">Visibilidad en Tiempo Real</h3>
                            <p class="text-[#A1A09A]">Acceso instantáneo a datos precisos de tu inventario y compras</p>
                        </div>
                    </div>

                    <div class="flex gap-4 animate-slideInLeft delay-200">
                        <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg bg-[#FF6B00]/20 border border-[#FF6B00]/40">
                            <svg class="icon-checkmark" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <polyline points="20 6 9 17 4 12" stroke="#FF6B00" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white mb-2">Cumplimiento Normativo</h3>
                            <p class="text-[#A1A09A]">Auditoría completa garantiza transparencia y cumplimiento</p>
                        </div>
                    </div>

                    <div class="flex gap-4 animate-slideInRight delay-200">
                        <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg bg-[#FF6B00]/20 border border-[#FF6B00]/40">
                            <svg class="icon-checkmark" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <polyline points="20 6 9 17 4 12" stroke="#FF6B00" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white mb-2">Toma de Decisiones Informada</h3>
                            <p class="text-[#A1A09A]">Reportes y datos para estrategias de negocio basadas en datos</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección de seguridad -->
        <section class="py-32 px-4 md:px-6">
            <div class="max-w-6xl mx-auto">
                <div class="bg-[#1D1D1A] border border-[#3E3E3A] rounded-2xl p-8 md:p-12 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-l from-[#FF6B00]/10 to-transparent rounded-full blur-3xl -z-10"></div>

                    <div class="grid lg:grid-cols-2 gap-12 items-center relative z-10">
                        <div class="animate-fadeIn">
                            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                                Seguridad de Nivel Empresarial
                            </h2>
                            <ul class="space-y-4">
                                <li class="flex gap-3">
                                    <svg class="icon-svg" style="width: 24px; height: 24px; flex-shrink: 0;" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="6" y="11" width="12" height="9" rx="1"/>
                                        <path d="M9 11V8c0-1.7 1.3-3 3-3s3 1.3 3 3v3"/>
                                        <circle cx="12" cy="15.5" r="1.5"/>
                                    </svg>
                                    <span class="text-[#A1A09A]"><strong class="text-white">Autenticación segura:</strong> Inicio de sesión y verificación de correo obligatoria</span>
                                </li>
                                <li class="flex gap-3">
                                    <svg class="icon-svg" style="width: 24px; height: 24px; flex-shrink: 0;" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 12c0-3.3 2.7-6 6-6s6 2.7 6 6M12 2v8M7 7l2.8 2.8M17 7l-2.8 2.8"/>
                                    </svg>
                                    <span class="text-[#A1A09A]"><strong class="text-white">Control de Acceso:</strong> Sistema de roles y permisos granulares</span>
                                </li>
                                <li class="flex gap-3">
                                    <svg class="icon-svg" style="width: 24px; height: 24px; flex-shrink: 0;" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 6h18v12c0 1-1 2-2 2H5c-1 0-2-1-2-2V6"/>
                                        <line x1="8" y1="3" x2="8" y2="6"/>
                                        <line x1="16" y1="3" x2="16" y2="6"/>
                                        <line x1="3" y1="9" x2="21" y2="9"/>
                                    </svg>
                                    <span class="text-[#A1A09A]"><strong class="text-white">Auditoría Completa:</strong> Registro de quién, qué y cuándo</span>
                                </li>
                                <li class="flex gap-3">
                                    <svg class="icon-svg" style="width: 24px; height: 24px; flex-shrink: 0;" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 2l9 5v8c0 8-9 9-9 9s-9-1-9-9v-8l9-5"/>
                                        <line x1="12" y1="8" x2="12" y2="14"/>
                                        <line x1="9" y1="11" x2="15" y2="11"/>
                                    </svg>
                                    <span class="text-[#A1A09A]"><strong class="text-white">Protección de Datos:</strong> Cumplimiento de normas de seguridad</span>
                                </li>
                            </ul>
                        </div>

                        <div class="animate-float delay-300">
                            <div class="relative">
                                <div class="absolute inset-0 bg-gradient-to-r from-[#FF6B00] to-transparent rounded-2xl blur-2xl opacity-20"></div>
                                <div class="relative bg-[#161615] border border-[#FF6B00]/30 rounded-2xl p-8">
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-2">
                                            <div class="w-2 h-2 rounded-full bg-[#FF6B00]"></div>
                                            <div class="h-2 bg-[#3E3E3A] rounded w-2/3"></div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <div class="w-2 h-2 rounded-full bg-[#FF6B00]"></div>
                                            <div class="h-2 bg-[#3E3E3A] rounded w-1/2"></div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <div class="w-2 h-2 rounded-full bg-[#FF6B00]"></div>
                                            <div class="h-2 bg-[#3E3E3A] rounded w-3/4"></div>
                                        </div>
                                        <div class="pt-6 border-t border-[#3E3E3A]">
                                            <div class="text-center py-3">
                                                <div class="text-2xl font-bold text-[#FF6B00]">100%</div>
                                                <div class="text-xs text-[#A1A09A] mt-1">Seguro</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección de tecnología -->
        <section class="py-32 px-4 md:px-6 border-t border-[#3E3E3A]">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16 animate-fadeIn">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                        Construido con tecnología moderna
                    </h2>
                    <p class="text-[#A1A09A]">Utilizamos las mejores herramientas para garantizar rendimiento y escalabilidad</p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-[#161615] border border-[#3E3E3A] rounded-lg p-6 text-center hover:border-[#FF6B00] transition-colors animate-fadeInUp">
                        <svg class="icon-svg mb-3 mx-auto" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="24" cy="24" r="4"/>
                            <path d="M24 10v4M24 34v4M10 24h4M34 24h4"/>
                            <circle cx="15" cy="15" r="1.5"/>
                            <circle cx="33" cy="15" r="1.5"/>
                            <circle cx="15" cy="33" r="1.5"/>
                            <circle cx="33" cy="33" r="1.5"/>
                        </svg>
                        <h3 class="font-semibold text-white mb-2">Laravel 12</h3>
                        <p class="text-sm text-[#A1A09A]">Framework PHP robusto y confiable</p>
                    </div>

                    <div class="bg-[#161615] border border-[#3E3E3A] rounded-lg p-6 text-center hover:border-[#FF6B00] transition-colors animate-fadeInUp delay-100">
                        <svg class="icon-svg mb-3 mx-auto" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <rect x="8" y="12" width="10" height="10"/>
                            <rect x="20" y="12" width="10" height="10"/>
                            <rect x="32" y="12" width="8" height="10"/>
                            <rect x="8" y="26" width="10" height="10"/>
                            <rect x="20" y="26" width="10" height="10"/>
                            <rect x="32" y="26" width="8" height="10"/>
                        </svg>
                        <h3 class="font-semibold text-white mb-2">Tailwind CSS 4</h3>
                        <p class="text-sm text-[#A1A09A]">Estilos modernos y adaptables</p>
                    </div>

                    <div class="bg-[#161615] border border-[#3E3E3A] rounded-lg p-6 text-center hover:border-[#FF6B00] transition-colors animate-fadeInUp delay-200">
                        <svg class="icon-svg mb-3 mx-auto" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <cylinder cx="24" cy="24" r="10" height="24"/>
                            <circle cx="24" cy="12" r="10"/>
                            <line x1="24" y1="12" x2="24" y2="36"/>
                            <ellipse cx="24" cy="36" rx="10" ry="5"/>
                        </svg>
                        <h3 class="font-semibold text-white mb-2">SQLite/MySQL</h3>
                        <p class="text-sm text-[#A1A09A]">Base de datos confiable y escalable</p>
                    </div>

                    <div class="bg-[#161615] border border-[#3E3E3A] rounded-lg p-6 text-center hover:border-[#FF6B00] transition-colors animate-fadeInUp delay-300">
                        <svg class="icon-svg mb-3 mx-auto" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 36L24 6l12 30M8 28h32M10 32h28"/>
                        </svg>
                        <h3 class="font-semibold text-white mb-2">Plantillas Blade</h3>
                        <p class="text-sm text-[#A1A09A]">Plantillas eficientes y seguras</p>
                    </div>

                    <div class="bg-[#161615] border border-[#3E3E3A] rounded-lg p-6 text-center hover:border-[#FF6B00] transition-colors animate-fadeInUp delay-400">
                        <svg class="icon-svg mb-3 mx-auto" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <path d="M24 4l14 6v10c0 12-14 16-14 16s-14-4-14-16v-10z"/>
                            <circle cx="24" cy="26" r="4"/>
                            <line x1="24" y1="30" x2="24" y2="36"/>
                        </svg>
                        <h3 class="font-semibold text-white mb-2">Seguridad</h3>
                        <p class="text-sm text-[#A1A09A]">Protección de nivel empresarial</p>
                    </div>

                    <div class="bg-[#161615] border border-[#3E3E3A] rounded-lg p-6 text-center hover:border-[#FF6B00] transition-colors animate-fadeInUp delay-500">
                        <svg class="icon-svg mb-3 mx-auto" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <rect x="10" y="14" width="28" height="20" rx="1"/>
                            <line x1="10" y1="18" x2="38" y2="18"/>
                            <line x1="15" y1="22" x2="15" y2="30"/>
                            <line x1="24" y1="22" x2="24" y2="30"/>
                            <line x1="33" y1="22" x2="33" y2="30"/>
                        </svg>
                        <h3 class="font-semibold text-white mb-2">Auditoría</h3>
                        <p class="text-sm text-[#A1A09A]">Trazabilidad completa de operaciones</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección CTA -->
        <section class="py-32 px-4 md:px-6 bg-gradient-to-r from-[#FF6B00]/10 to-transparent border-t border-[#3E3E3A]">
            <div class="max-w-4xl mx-auto text-center animate-fadeIn">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6">
                    ¿Listo para Transformar tu Negocio?
                </h2>
                <p class="text-lg text-[#A1A09A] mb-8">
                    Comienza hoy mismo y experimenta la diferencia de un sistema de control de inventarios profesional
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-8 py-4 text-white font-semibold bg-[#FF6B00] rounded-lg hover:bg-[#E55A00] transition-all transform hover:scale-105 shadow-lg">
                            Crear Cuenta Gratis
                        </a>
                    @endif
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="px-8 py-4 text-[#FF6B00] font-semibold border border-[#FF6B00] rounded-lg hover:bg-[#FF6B00]/10 transition-all">
                            Ingresar a mi Cuenta
                        </a>
                    @endif
                </div>
            </div>
        </section>

        <!-- Pie de página -->
        <footer class="border-t border-[#3E3E3A] py-16 px-4 md:px-6 bg-[#0a0a0a]">
            <div class="max-w-6xl mx-auto text-center">
                <div class="mb-6">
                    <div class="text-2xl font-bold text-white mb-2">
                        <span class="text-[#FF6B00]">Inve</span>soft
                    </div>
                    <p class="text-[#A1A09A] text-sm">Sistema integral de control de inventarios para empresas</p>
                </div>
                <div class="border-t border-[#3E3E3A] pt-6">
                    <p class="text-[#A1A09A] text-sm">
                        © 2024 Invesoft. Todos los derechos reservados.
                    </p>
                </div>
            </div>
        </footer>

        <script>
            // Generate animated background dots
            function createBackgroundDots() {
                const container = document.getElementById('backgroundDots');
                const dotCount = 50;

                for (let i = 0; i < dotCount; i++) {
                    const dot = document.createElement('div');
                    dot.className = 'dot';

                    const x = Math.random() * 100;
                    const y = Math.random() * 100;
                    const duration = 15 + Math.random() * 20;
                    const delay = Math.random() * 5;

                    const tx = (Math.random() - 0.5) * 200;
                    const ty = (Math.random() - 0.5) * 200;

                    dot.style.left = x + '%';
                    dot.style.top = y + '%';
                    dot.style.setProperty('--tx', tx + 'px');
                    dot.style.setProperty('--ty', ty + 'px');
                    dot.style.animation = `floatDot ${duration}s ease-in-out ${delay}s infinite`;

                    container.appendChild(dot);
                }
            }

            // Initialize dots when DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', createBackgroundDots);
            } else {
                createBackgroundDots();
            }
        </script>
    </body>
</html>
