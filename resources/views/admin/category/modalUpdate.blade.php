 <!-- Modal Update -->
        <div class="modal fade" id="edit{{ $jay->id }}">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Update Data Category</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('update.category') }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <input type="hidden" value="{{ $jay->id }}" name="id"> 
                        <input type="text" name="category" class="form-control" placeholder="Masukkan Data Category" value="{{ $jay->category }}">
                    </div>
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