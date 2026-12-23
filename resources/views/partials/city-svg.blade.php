{{-- Simple landmark drawing for each city; $city, $bg --}}
<svg viewBox="0 0 240 130" aria-hidden="true" class="w-100 d-block">
  <rect width="240" height="130" fill="{{ $bg }}"/><circle cx="196" cy="34" r="14" fill="#fff" opacity=".55"/><path d="M0 116h240v14H0z" fill="#000" opacity=".22"/>
  <g fill="#fff" opacity=".92">
  @switch($city)
    @case('Delhi')<path fill-rule="evenodd" d="M82 116V40h76v76h-20V80a18 18 0 0 0-36 0v36zM88 30h64v7H88zM98 22h44v6H98z"/>@break
    @case('Mumbai')<path fill-rule="evenodd" d="M56 116V58h128v58h-16V88a10 10 0 0 0-20 0v28h-12V84a16 16 0 0 0-32 0v32H92V88a10 10 0 0 0-20 0v28zM100 58a20 20 0 0 1 40 0zM60 58V40h8v18zM172 58V40h8v18z"/>@break
    @case('Bangalore')<path d="M40 116V80h160v36zM92 80V62h56v18zM102 62a18 18 0 0 1 36 0zM118 44V30h4v14zM52 80a10 10 0 0 1 20 0zM168 80a10 10 0 0 1 20 0z"/>@break
    @case('Chennai')<path d="M80 116l8-22h64l8 22zM90 91l6-18h48l6 18zM98 70l5-16h34l5 16zM105 51l4-14h22l4 14zM111 34a9 9 0 0 1 18 0z"/>@break
    @case('Kolkata')<path d="M30 98h180v6H30zM70 116V46h8v70zM162 116V46h8v70z"/><path d="M30 98Q60 88 74 48Q120 104 166 48Q180 88 210 98M50 92v8M94 70v28M120 77v21M146 70v28M190 92v8" fill="none" stroke="#fff" stroke-width="3"/>@break
    @case('Hyderabad')<path fill-rule="evenodd" d="M84 116V64h72v52h-20V94a16 16 0 0 0-32 0v22zM74 116V36h10v80zM156 116V36h10v80zM72 36a7 9 0 0 1 14 0zM154 36a7 9 0 0 1 14 0zM90 56h60v6H90z"/>@break
    @case('Pune')<path fill-rule="evenodd" d="M40 116V66h10v-8h10v8h10v-8h10v8h16V44h8v-8h8v8h16v-8h8v8h8v22h16v-8h10v8h10v-8h10v8h10v50h-66V94a14 14 0 0 0-28 0v22z"/>@break
    @default<path d="M30 100h180v7H30zM60 100V44h6v56zM174 100V44h6v56zM96 100V60h48v40zM104 60a16 18 0 0 1 32 0z"/><path d="M30 98Q50 86 63 46Q120 112 177 46Q190 86 210 98" fill="none" stroke="#fff" stroke-width="3"/>
  @endswitch
  </g>
</svg>
