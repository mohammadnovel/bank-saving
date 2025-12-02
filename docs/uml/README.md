# UML Diagrams - Viewing Guide

Sistem ini menyediakan diagram UML dalam 2 format:

## Format 1: PlantUML (.wsd)

File-file dengan ekstensi `.wsd` di folder `docs/uml/`

### Cara Melihat PlantUML (.wsd):

#### Option 1: VS Code Extension

1. Install extension: "PlantUML"
2. Buka file `.wsd`
3. Tekan `Alt+D` untuk preview

#### Option 2: Online (Paling Mudah - Tidak Perlu Install Graphviz)

1. Buka https://www.planttext.com/
2. Copy-paste isi file `.wsd`
3. Klik "Refresh" - diagram langsung muncul!

#### Option 3: Install Graphviz (Jika Ingin Preview di VS Code)

```bash
# Untuk macOS
brew install graphviz

# Setelah install, restart VS Code
```

## Format 2: Mermaid (.md) - RECOMMENDED ✅

File-file dengan suffix `-mermaid.md` di folder `docs/uml/`

### Keuntungan Mermaid:

-   ✅ Lebih modern dan aktif dikembangkan
-   ✅ Didukung natively oleh GitHub, GitLab, dan banyak platform
-   ✅ **Tidak perlu Graphviz atau dependency eksternal**
-   ✅ Lebih mudah di-maintain

### Cara Melihat Mermaid:

#### Option 1: GitHub/GitLab (PALING MUDAH)

Langsung buka file `.md` di GitHub/GitLab - diagram akan otomatis ter-render!

#### Option 2: VS Code

1. Install extension: "Markdown Preview Mermaid Support"
2. Buka file `.md`
3. Tekan `Cmd+Shift+V` (Mac) atau `Ctrl+Shift+V` (Windows)

#### Option 3: Online Editor

1. Buka https://mermaid.live/
2. Copy-paste kode mermaid dari file
3. Diagram akan langsung muncul

## Daftar Diagram yang Tersedia

### Mermaid (Recommended):

-   `erd-mermaid.md` - Entity Relationship Diagram
-   `class-diagram-mermaid.md` - Class Diagram
-   `sequence-withdraw-mermaid.md` - Sequence Diagram untuk Withdrawal
-   `flowchart-withdraw-mermaid.md` - Flowchart Proses Withdrawal

### PlantUML (.wsd):

-   `erd.wsd` - Entity Relationship Diagram
-   `class-diagram.wsd` - Class Diagram
-   `use-case.wsd` - Use Case Diagram
-   `sequence-withdraw.wsd` - Sequence Diagram Withdrawal
-   `sequence-deposit.wsd` - Sequence Diagram Deposit
-   `activity-withdraw.wsd` - Activity Diagram Withdrawal

## Rekomendasi

### Untuk Preview Cepat Tanpa Install Apapun:

**Gunakan file Mermaid** di https://mermaid.live/ atau langsung di GitHub

### Untuk PlantUML Tanpa Install Graphviz:

**Gunakan https://www.planttext.com/** - upload file `.wsd` dan langsung preview!

## Troubleshooting

### Error: "Cannot run program /opt/local/bin/dot"

Ini berarti Graphviz belum terinstall. Solusi:

1. Install Graphviz: `brew install graphviz` (macOS)
2. ATAU gunakan online editor: https://www.planttext.com/
3. ATAU gunakan file Mermaid yang tidak perlu Graphviz
