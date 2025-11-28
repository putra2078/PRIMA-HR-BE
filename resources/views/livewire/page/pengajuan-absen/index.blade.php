
<div x-cloak="" class="min-h-screen bg-white p-5 ml-64 rounded dark:bg-darkbg" x-data="{showModal: @entangle('showModal'), showFilter: @entangle('showFilter')}">
  @section('title', 'Pengajuan Absensi')
    <div class="p-5 bg-white dark:bg-darkbg rounded-xl shadow-md dark:shadow-lg shadow-gray-200 dark:shadow-gray-900/40 border border-gray-200 dark:border-gray-700 flex flex-col gap-5">
            <h1 class=" text-lg dark:text-white">Data Absensi</h1>
            <hr class="border-grayColor -mx-5">
            <p class="dark:text-white">Berikut adalah data pengajuan Lembur. Anda dapat menyetujui atau menolak pengajuan Lembur dengan cara menekan tombol verifikasi. </p>
        <div class="flex justify-end items-center">
          <div class="flex gap-2">
            {{-- search --}}
            <div class="flex  gap-2 p-2 shadow-sm dark:shadow-gray-700 rounded-md">
                  <i class="fa-solid fa-magnifying-glass text-xl dark:text-white "></i>
                  <input 
                  wire:model.live="search"
                  type="text" 
                  class="focus:outline-none dark:placeholder:text-grayColor dark:text-white" placeholder="{{ __('attendance.search') }}">
              </div>
              {{-- filter --}}
              <button wire:click="$set('showFilter', true)"
                  class="inline-flex items-center px-4 py-2 bg-primary rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary/50 focus:outline-none transition ease-in-out duration-150">
                  <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                  </svg>
                  Filter
              </button>
          </div>
            
              
        </div>
        {{-- table --}}
      <div class="w-full overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50 dark:bg-formdark">
            <tr class="text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300">
              <th class="px-4 py-3 text-left">{{ __('all-employee.action') }}</th>
              <th class="px-4 py-3 text-left">image</th>
              <th class="px-4 py-3 text-left">{{ __('attendance.employee_name') }}</th>
              <th class="px-4 py-3 text-left">Tanggal Absen</th>
              <th class="px-4 py-3 text-left">Jenis Pengajuan</th>
              <th class="px-4 py-3 text-left">{{ __('attendance.status') }}</th>
              <th class="px-4 py-3 text-left">Tanggal Pengajuan</th>
            </tr>
          </thead>
          <tbody class="bg-white dark:bg-darkbg divide-y divide-gray-200 dark:divide-gray-700">
            @if ($dataAbsensi->isEmpty())
                <tr>
                    <td colspan="9">
                        <div class="flex flex-col items-center justify-center py-10">
                            <i class="fa-solid fa-magnifying-glass text-gray-500 text-4xl py-8"></i>
                            <span class="text-gray-500 text-xl">Tidak ada data ditemukan</span>
                        </div>
                    </td>
                </tr>
            @endif
            @foreach ($dataAbsensi as $item)
              <tr class="border-b border-gray-200 dark:border-formdark h-14 text-gray-700 dark:text-white ">
                <td class="px-4 py-3">
                    <span 
                      wire:click="setIdKaryawan({{$item->id}}, {{ $item->karyawan_id}})"
                      class="inline-flex px-2 py-1 text-xs font-semibold rounded text-white cursor-pointer {{ $item->status != 'Pending' ? 'bg-primary' : 'bg-green-600' }}">
                      {{ $item->status != "Pending" ? 'Lihat Detail' : 'Verifikasi' }}
                    </span>
                  
                </td>
                <td class="px-4 py-3">
                  @if ($item->karyawan->foto && file_exists(public_path($item->karyawan->foto)))
                    <img src="{{ asset($item->karyawan->foto) }}" alt="Profile" class="w-9 h-9 rounded-full object-cover">
                  @else 
                    <img src="{{ asset('images/default-profile-image.png') }}" alt="Profile" class="w-9 h-9 rounded-full object-cover">
                  @endif
                </td>
                <td class="px-4 py-3">
                  <div class="flex items-center gap-3">
                    <span>{{ $item->karyawan->nama_karyawan }}</span>
                  </div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">{{ Carbon\Carbon::parse($item->tanggal)->format('Y-m-d')}}</td>
                <td class="px-4 py-3 whitespace-nowrap">{{ Str::ucfirst($item->kategoriAbsensi->nama)}}</td>
                <td class="px-4 py-3">
                  <span
                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full  
                    {{ 
                      $item->status == 'Disetujui' ? 'bg-green-100 text-green-800' 
                      : ($item->status == 'Ditolak' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800')
                    }}">
                    {{ $item->status }}
                  </span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">{{ Carbon\Carbon::parse($item->created_at)->format('Y-m-d H:i') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
        {{ $dataAbsensi->links() }}
      </div>
    </div>


<!-- Modal  -->
  <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" x-show="showModal">
    <!-- Modal Box -->
    <div class="dark:bg-modaldark bg-white text-white w-full max-w-xl rounded-xl p-6 shadow-xl">
      
      <!-- Judul -->
      <h2 class="text-xl font-semibold mb-6 border-b border-gray-700 pb-2 text-gray-700 dark:text-white">Form Pengajuan Absen</h2>

      <!-- Informasi Karyawan -->
      <div class="grid grid-cols-2 gap-y-4 gap-x-6 text-sm mb-4">
        <div class="cursor-not-allowed">
          <p class="dark:text-white text-gray-700 font-semibold">Nama</p>
          <p class="dark:text-white text-gray-700 ">{{ $name }}</p>
        </div>
        <div class="cursor-not-allowed">
          <p class="dark:text-white text-gray-700 font-semibold">NIK</p>
          <p class="dark:text-white text-gray-700 ">{{ $nip }}</p>
        </div>
        <div class="cursor-not-allowed">
          <p class="dark:text-white text-gray-700 font-semibold">Jabatan</p>
          <p class="dark:text-white text-gray-700 ">{{ $jabatan }}</p>
        </div>
        <div class="cursor-not-allowed">
          <p class="dark:text-white text-gray-700 font-semibold">Divisi</p>
          <p class="dark:text-white text-gray-700 ">{{ $divisi }}</p>
        </div>
        {{-- tanggal absen --}}
        <div class="cursor-not-allowed">
          <p class="dark:text-white text-gray-700 font-semibold">Tanggal Absen</p>
          <p class="dark:text-white text-gray-700 ">{{ $tanggal}}</p>
        </div>
        <!-- Jenis Pengajuan  -->
        <div class="cursor-not-allowed">
          <p class="dark:text-white text-gray-700 font-semibold">Jenis Pengajuan</p>
          <p class="dark:text-white text-gray-700 ">{{ $jenisPengajuan }}</p>
        </div>

        <!-- Keterangan -->
        <div class="mb-4 cursor-not-allowed">
          <p class="dark:text-white text-gray-700 font-semibold">Keterangan</p>
          <p class="dark:text-white text-gray-700 ">
            {{ $keterangan }}
          </p>
        </div>
      </div>

      <!-- Konfirmasi Atasan -->
      <div class="mb-5">
        {{-- jika status di databse bukan pending tampilkan detail pengajuan absen yang tidak bisa di ubah --}}
        @if ($status != 'Pending')
          <div class="cursor-not-allowed mb-4">
            <p class="dark:text-white text-gray-700 font-semibold text-sm ">Status Pengajuan</p>
            <p class="w-full text-sm border border-gray-300 dark:border-gray-600 rounded-md py-2 px-3 bg-white text-black focus:outline-none dark:bg-formdark dark:text-white">{{ $status}}</p>
          </div>

          {{-- jika status di tolak tampilkan detail alasan --}}
          @if ($status == 'Ditolak')
            <div class="cursor-not-allowed mb-4">
              <p class="dark:text-white text-gray-700 font-semibold text-sm ">Alasan Ditolak</p>
              <p class="w-full text-sm border border-gray-300 dark:border-gray-600 rounded-md py-2 px-3 bg-white text-black focus:outline-none dark:bg-formdark dark:text-white">{{ $alasan}}</p>
            </div>
          @endif
            {{-- tombol back --}}
            <div class="flex justify-end gap-3 border-t border-gray-700 pt-4">
              <div class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded" x-on:click="showModal = false">Kembali</div>
            </div>
            {{-- jika status pending data bisa di ubah --}}
          @else
          <form wire:submit.prevent="updateStatus">
              <div class="mb-4">
                  <select wire:model.live="statusLive"
                      class="w-full text-sm border border-gray-300 dark:border-gray-600 rounded-md py-2 px-3 bg-white text-black focus:outline-none dark:bg-formdark dark:text-white">
                      <option value="Pending">Pilih Status</option>
                      <option value="Disetujui">Disetujui</option>
                      <option value="Ditolak">Ditolak</option>
                  </select>
              </div>
              {{-- alasan ditolak --}}
              @if ($statusLive == 'Ditolak')
              <div>
                <p class="text-gray-700 dark:text-white text-sm mb-1">Alasan Ditolak</p>
                <textarea
                    wire:model="alasan"
                    placeholder="Catatan dari atasan (Opsional)"
                    class="w-full dark:bg-formdark dark:text-white text-gray-700 font-semibold border border-gray-600 rounded p-2 text-sm focus:outline-none focus:ring focus:border-blue-500"
                    rows="2"
                ></textarea>
              </div>
              @endif
                <!-- Tombol Aksi -->
                <div class="flex justify-end gap-3 border-t border-gray-700 pt-4">
                  <div class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded" x-on:click="showModal = false">Batal</div>
                  
                  <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded">Submit</button>
                </div>
            </form>
        @endif
        
      </div>
    </div>
  </div>  
{{-- Modal close --}}


{{-- modal filter --}}
<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" x-show="showFilter">
  <div class="bg-white dark:bg-modaldark rounded-2xl shadow-lg w-full max-w-lg p-6 relative">

    {{-- close --}}
    <button class="absolute top-3 right-3 text-gray-500 hover:text-red-500" x-on:click="showFilter = false">
      ✕
    </button>

    <h2 class="text-xl font-semibold mb-5 text-gray-800 dark:text-white">Filter Data Karyawan</h2>

    <form class="flex flex-col gap-5" wire:submit.prevent="filterSubmit">
    {{-- karyawan --}}
      <div x-data="{ open: false, search: '', selectAll: false }" class="relative">
          <label class="block text-sm font-medium text-gray-700 mb-1 dark:text-white">
              Karyawan
          </label>
          {{-- open dropdown --}}
          <button 
              type="button" 
              @click="open = !open"
              class="w-full flex justify-between items-center border border-gray-300 dark:border-gray-600 rounded-md py-2 px-3 bg-white dark:bg-formdark text-sm text-black dark:text-white"
          >
              Pilih Karyawan
              <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 9l-7 7-7-7" />
              </svg>
          </button>

          <!-- Dropdown -->
          <div 
              x-show="open" 
              @click.away="open = false"
              class="absolute z-50 mt-1 w-full text-sm border border-gray-300 dark:border-gray-600 rounded-md py-2 px-1 bg-white text-black focus:outline-none dark:bg-formdark dark:text-white  shadow-lg max-h-72"
          >
              <!-- Search box -->
              <div class="p-2 border-b border-gray-200 dark:border-gray-600">
                  <input 
                      type="text" 
                      placeholder="Cari karyawan..." 
                      x-model="search"
                      class="w-full px-2 py-1 focus:outline-none text-sm border-gray-300 rounded dark:bg-gray-600 dark:text-white"
                  >
              </div>

              <!-- Select All -->
              <label class="flex items-center px-3 py-2 text-sm font-semibold cursor-pointer bg-gray-50 dark:bg-gray-700">
                  <input 
                      type="checkbox" 
                      x-model="selectAll"
                      @change="
                          if(selectAll){
                              @this.set('karyawan_id', {{ $dataKaryawan->pluck('id') }});
                          }else{
                              @this.set('karyawan_id', []);
                          }
                      "
                      class="mr-2"  
                  >
                  Pilih Semua
              </label>

              <!-- List -->
              <div class="max-h-60 overflow-y-auto">
                  @foreach($dataKaryawan as $item)
                      <template x-if="{{ json_encode(strtolower($item->nama_karyawan)) }}.includes(search.toLowerCase())">
                          <label class="flex items-center px-3 py-2 text-sm cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700">
                              <input 
                                  type="checkbox" 
                                  value="{{ $item->id }}" 
                                  wire:model="karyawan_id"
                                  class="mr-2"
                              >
                              {{ $item->nama_karyawan }}
                          </label>
                      </template>
                  @endforeach
              </div>
          </div>
      </div>

      {{-- status --}}
      <div>
        <label for="dari" class="block text-sm font-medium text-gray-700 mb-1 dark:text-white">Status</label>
          <select wire:model="status_filter"
              class="w-full text-sm border border-gray-300 dark:border-gray-600 rounded-md py-2 px-3 bg-white text-black focus:outline-none dark:bg-formdark dark:text-white">
              <option value="">Semua Status</option>
              <option value="Pending">Pending</option>
              <option value="Disetujui">Disetujui</option>
              <option value="Ditolak">Ditolak</option>
          </select>
      </div>
      
      {{-- filter --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1 dark:text-white">Rentang Waktu</label>
        <select wire:model.live="filter_temp.rentang_waktu" class="bg-gray-50 dark:bg-formdark border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
              <option value="hari_ini" >Hari Ini (default)</option>
              <option value="kemarin">Kemarin</option>
              <option value="7">7 Hari yang lalu</option>
              <option value="bulan_ini">Bulan Ini</option>
              <option value="bulan_lalu">Bulan Lalu</option>
              <option value="tahun_ini">Tahun Ini</option>
              <option value="rentang">Rentang Tanggal</option>
          </select>
      </div>
      
      @if ($filter_temp['rentang_waktu'] == 'rentang')
      <!-- Tanggal Dari & Sampai -->
      <div class=" grid grid-cols-2 gap-4">
        <div>
          <label for="dari" class="block text-sm font-medium text-gray-700 mb-1 dark:text-white">Dari Tanggal *</label>
          <input type="date" wire:model="fromDate" class="text-sm w-full rounded-lg dark:bg-formdark py-2 px-3 dark:text-white shadow-sm shadow-primaryShadow focus:outline-none">
        </div>
        <div>
          <label for="sampai" class="block text-sm font-medium text-gray-700 mb-1 dark:text-white">Sampai Tanggal *</label>
          <input type="date" wire:model="toDate" class="text-sm w-full rounded-lg dark:bg-formdark py-2 px-3 dark:text-white shadow-sm shadow-primaryShadow focus:outline-none">
        </div>
      </div>
      @endif


      <!-- Tombol Aksi -->
      <div class="flex justify-end space-x-3">
        <button type="reset"
        class="px-6 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 dark:hover:text-primary dark:text-white">
          Reset
        </button>
        <button type="submit" class="px-6 py-2 rounded-lg bg-primary text-white hover:bg-blue-700">
          Terapkan
        </button>
      </div>
    </form>
  </div>
</div>
{{-- modal filter  close--}}

</div>  