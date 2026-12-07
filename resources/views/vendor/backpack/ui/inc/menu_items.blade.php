{{-- Admin navigation shared by Backpack themes. --}}
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('dashboard') }}"><i class="la la-home nav-icon"></i> <span>{{ trans('backpack::base.dashboard') }}</span></a></li>
<li class='nav-item'><a class='nav-link' href='{{ backpack_url('article') }}'><i class='nav-icon la la-newspaper'></i> <span>Články</span></a></li>
<li class='nav-item'><a class='nav-link' href='{{ backpack_url('news') }}'><i class='nav-icon la la-calendar'></i> <span>Aktuality</span></a></li>
<li class='nav-item'><a class='nav-link' href='{{ backpack_url('tag') }}'><i class='nav-icon la la-tag'></i> <span>Tagy</span></a></li>
<li class='nav-item'><a class='nav-link' href='{{ backpack_url('member') }}'><i class='nav-icon la la-user'></i> <span>Kto sme</span></a></li>
<li class='nav-item'><a class='nav-link' href='{{ backpack_url('faq') }}'><i class='nav-icon la la-question'></i> <span>FAQ</span></a></li>
<li class='nav-item'><a class='nav-link' href='{{ backpack_url('info') }}'><i class='nav-icon la la-info'></i> <span>Zámer</span></a></li>
<li class='nav-item'><a class='nav-link' href='{{ backpack_url('partner') }}'><i class='nav-icon la la-user-friends'></i> <span>Partneri</span></a></li>
<li class='nav-item'><a class='nav-link' href='{{ backpack_url('support') }}'><i class='nav-icon la la-share-alt'></i> <span>Podpora a spolupráca</span></a></li>
@php($statute = App\Models\Statute::first())
@if ($statute)
<li class='nav-item'><a class='nav-link' href='{{ backpack_url('statute/' .  $statute->id . '/edit') }}'><i class='nav-icon la la-file-alt'></i> <span>Štatút</span></a></li>
@endif
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('elfinder') }}"><i class="nav-icon la la-files-o"></i> <span>Súbory</span></a></li>
