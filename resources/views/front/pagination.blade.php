          {{-- <div class="clearfix text-center mt-5">
                       <nav aria-label="Page navigation example">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true"><i
                                    class="bi bi-arrow-left"></i></a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#"><i class="bi bi-arrow-right"></i></a>
                        </li>
                    </ul>
                </nav> 
            </div> --}}
          <div class="clearfix text-center mt-5">
              <nav aria-label="Page navigation example">
                  @if ($paginator->hasPages())
                      <ul class="pagination justify-content-center">
                          @if ($paginator->onFirstPage())
                              <li class="page-item disabled"><span class="page-link">← Previous</span></li>
                          @else
                              <li class="page-item"><a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                                      class="page-link">← Previous</a></li>
                          @endif
                          @foreach ($elements as $element)
                              @if (is_string($element))
                                  <li class="page-item disabled"><span>{{ $element }}</span></li>
                              @endif
                              @if (is_array($element))
                                  @foreach ($element as $page => $url)
                                      @if ($page == $paginator->currentPage())
                                          <li class="page-item active my-active"><span
                                                  class="page-link">{{ $page }}</span></li>
                                      @else
                                          <li><a href="{{ $url }}">{{ $page }}</a></li>
                                      @endif
                                  @endforeach
                              @endif
                          @endforeach
                          @if ($paginator->hasMorePages())
                              <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">Next →</a></li>
                          @else
                              <li class="page-item disabled"><span class="page-link">Next →</span></li>
                          @endif
                      </ul>
                  @endif
              </nav>
          </div>
