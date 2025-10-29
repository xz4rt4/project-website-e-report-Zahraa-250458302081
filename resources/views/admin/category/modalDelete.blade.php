 <!-- Modal Create -->
        <div class="modal fade" id="delete{{ $jay->id }}">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Hapus Data Category</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('delete.category') }}" method="post">
                    @csrf
                    @method('DELETE')
                        <input type="hidden" name="id" value="{{ $jay->id }}">
                        <p>Apakah Anda Yakin Ingin Menghapus Data {{ $jay->category }}?</p>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
              <button type="submit"  class="btn btn-primary">Simpan</button>
            </div>
          </div>
          </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>