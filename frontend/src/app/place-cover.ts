import { Component, input, signal } from "@angular/core";
import type { Place } from "./data";

@Component({
  selector: "tg-place-cover",
  standalone: true,
  host: { "[class.compact]": "compact()" },
  template: `
    @let item = place();
    @if (item.image && item.image !== failedPhoto()) {
      <img [src]="item.image" [alt]="item.name" loading="lazy" (error)="failedPhoto.set(item.image)" />
    } @else {
      <img [src]="'images/place-covers/' + (item.local ? 'local' : item.category) + '.webp'" alt="" loading="lazy" />
      <span class="illustration-label">Ảnh minh họa</span>
    }
  `,
  styles: [`
    :host { display: block; position: relative; overflow: hidden; background: #f2f4f7; }
    img { display: block; width: 100%; height: 100%; object-fit: cover; }
    .illustration-label {
      position: absolute; left: 8px; bottom: 8px; border-radius: 12px; padding: 3px 8px;
      background: rgb(16 24 40 / 86%); color: white; font-size: 11px; line-height: 1.35; font-weight: 600;
    }
    :host(.compact) .illustration-label { left: 3px; bottom: 3px; padding: 2px 4px; font-size: 9px; }
  `],
})
export class PlaceCover {
  readonly place = input.required<Place>();
  readonly compact = input(false);
  readonly failedPhoto = signal<string | null>(null);
}
