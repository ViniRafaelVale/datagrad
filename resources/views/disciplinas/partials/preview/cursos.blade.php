@php
  $padroesDr = $disc->padroesCursosReplicado();
@endphp

@forelse ($disc->cursos as $curso)
  <div class="card">
    <div class="card-header text-center" style="background-color: azure">
      Curso: <b>{{ $curso['codcur'] }} - {{ $curso->dr['nomcur'] ?? $curso->nomcur ?? '' }}</b>
    </div>

    @php
      $codcur = (string) $curso->codcur;
      $dadosCurso = $disc->cursos_dados[$codcur] ?? null;
      $dadosDr = $padroesDr[$codcur] ?? null;

      $tipoAtual = \App\Models\Disciplina::$tiposCurso[$dadosCurso['tipo'] ?? ''] ?? '-';
      $periodoAtual = !empty($dadosCurso['periodo']) ? $dadosCurso['periodo'] . 'º período' : '-';
      $cicloAtual = \App\Models\Disciplina::$ciclosCurso[$dadosCurso['ciclo'] ?? ''] ?? '-';

      $listaPrereqAtual = $dadosCurso['prerequisitos'] ?? [];
      sort($listaPrereqAtual);
      $prereqAtual = !empty($listaPrereqAtual) ? implode(', ', $listaPrereqAtual) : 'Sem pré-requisito';

      $tipoOrig = \App\Models\Disciplina::$tiposCurso[$dadosDr['tipo'] ?? ''] ?? '-';
      $periodoOrig = !empty($dadosDr['periodo']) ? $dadosDr['periodo'] . 'º período' : '-';
      $cicloOrig = \App\Models\Disciplina::$ciclosCurso[$dadosDr['ciclo'] ?? ''] ?? '-';

      $listaPrereqOrig = $dadosDr['prerequisitos'] ?? [];
      sort($listaPrereqOrig);
      $prereqOrig = !empty($listaPrereqOrig) ? implode(', ', $listaPrereqOrig) : 'Sem pré-requisito';

      $temDiff = !empty($disc->dr) && !empty($dadosDr);
    @endphp

    @if ($dadosCurso)
      <div class="text-center border rounded p-2 mt-2" style="background-color: #f8f9fa;">
        {{-- TIPO --}}
        Tipo:
        @if ($temDiff && $tipoOrig !== $tipoAtual)
          <span class="del">{{ $tipoOrig }}</span> <b class="ins">{{ $tipoAtual }}</b>
        @else
          <b>{{ $tipoAtual }}</b>
        @endif

        {{-- PERÍODO --}}
        | Período:
        @if ($temDiff && $periodoOrig !== $periodoAtual)
          <span class="del">{{ $periodoOrig }}</span> <b class="ins">{{ $periodoAtual }}</b>
        @else
          <b>{{ $periodoAtual }}</b>
        @endif

        {{-- CICLO --}}
        | Ciclo:
        @if ($temDiff && $cicloOrig !== $cicloAtual)
          <span class="del">{{ $cicloOrig }}</span> <b class="ins">{{ $cicloAtual }}</b>
        @else
          <b>{{ $cicloAtual }}</b>
        @endif

        {{-- PRÉ-REQUISITOS --}}
        | Pré-requisito(s):
        @if ($temDiff && $prereqOrig !== $prereqAtual)
          <span class="del">{{ $prereqOrig }}</span> <b class="ins">{{ $prereqAtual }}</b>
        @else
          <b>{{ $prereqAtual }}</b>
        @endif
      </div>
    @endif

    <div class="card-body p-1">
      @php
        $habilidades = $disc->habilidades($curso->codcur);
        $habilidadesIgl = $disc->habilidadesIgl($curso->codcur);
      @endphp
      <table class="table table-bordered table-sm w-100">
        <tr>
          <th colspan="2" class="titulo text-center" style="background-color: aliceBlue">
            Habilidades/Skills
          </th>
        </tr>
        <tr>
          @if (!empty($habilidades))
            <td class="px-3 copy-limit" style="width:50%;">
              @include('components.partials.copiar-btn')
              <div class="textarea">
                {!! implode('<br>', $habilidades) !!}
              </div>
            </td>
            <td class="px-3 copy-limit" style="width:50%;">
              @if (!empty($habilidadesIgl))
                @include('components.partials.copiar-btn')
                <div class="textarea">
                  {!! implode('<br>', $habilidadesIgl) !!}
                </div>
              @else
                <i>Sem versão em inglês</i>
              @endif
            </td>
          @else
            <td colspan="2" class="px-3 text-center">
              Sem habilidades selecionadas!
            </td>
          @endif
        </tr>
      </table>

      @php
        $competencias = $disc->competencias($curso->codcur);
        $competenciasIgl = $disc->competenciasIgl($curso->codcur);
      @endphp
      <table class="table table-bordered table-sm">
        <tr>
          <th colspan="2" class="titulo text-center" style="background-color: aliceBlue">
            Competências/Competences
          </th>
        </tr>
        <tr>
          @if (!empty($competencias))
            <td class="px-3 copy-limit" style="width:50%;">
              @include('components.partials.copiar-btn')
              <div class="textarea">
                {!! implode('<br>', $competencias) !!}
              </div>
            </td>
            <td class="px-3 copy-limit" style="width:50%;">
              @if (!empty($competenciasIgl))
                @include('components.partials.copiar-btn')
                <div class="textarea">
                  {!! implode('<br>', $competenciasIgl) !!}
                </div>
              @else
                <i>Sem versão em inglês</i>
              @endif
            </td>
          @else
            <td colspan="2" class="px-3 text-center">
              Sem competencias selecionadas!
            </td>
          @endif
        </tr>
      </table>

    </div>
  </div>
@empty
  <div class="card">
    <div class="card-header text-center" style="background-color: azure">
      Habilidades e competências
    </div>
    <div class="card-body p-1">
      Esta disciplina não é oferecida para cursos na Unidade.
    </div>
  </div>
@endforelse