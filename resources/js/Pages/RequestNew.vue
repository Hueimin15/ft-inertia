<template>
  <div class="req-wrap">
    <aside class="sidebar">
      <button class="side-btn" :class="{ active: activeTab === 'stationery' }" @click="switchTab('stationery')">文具</button>
      <button class="side-btn" :class="{ active: activeTab === 'sewing' }"     @click="switchTab('sewing')">針車零件</button>
      <button class="side-btn" :class="{ active: activeTab === 'ppe' }"        @click="switchTab('ppe')">防護具</button>
    </aside>
    <section class="card">
      <!-- ---------------------- 文具 ---------------------- -->
      <template v-if="activeTab === 'stationery'">
        <div class="card-title-row">
          <h2 class="card-title">建立文具請購單</h2>
          <div class="title-actions">
            <button class="btn-outline" @click="() => stationFile?.click()">匯入 Excel</button>
            <input ref="stationFile" type="file" accept=".xlsx,.xls,.csv" class="hidden-file" />
          </div>
        </div>

        <div class="lines">
          <div v-for="(line, idx) in lines" :key="line.id" class="line-row">
            <div class="line-head">
              <div class="title">表 #{{ idx + 1 }}</div>
              <div class="line-actions">
                <button type="button" class="btn-ghost" :disabled="lines.length === 1" @click="removeLine(idx)">刪除</button>
              </div>
            </div>

            <div class="line-body">
              <div class="line-fields">
                <div class="form-control small">
                  <label>領用日期</label>
                  <input type="date" v-model="line.date" required />
                </div>

                <div class="form-control">
                  <label>領取人名稱</label>
                  <input type="text" placeholder="輸入姓名" v-model.trim="line.requester" required />
                </div>

                <div class="form-control">
                  <label>領用單位</label>
                  <select v-model="line.dept" required>
                    <option value="" disabled>請選擇</option>
                    <option v-for="d in departmentsStationery" :key="d" :value="d">{{ d }}</option>
                  </select>
                </div>

                <div class="form-control">
                  <label>用途</label>
                  <input type="text" placeholder="請輸入用途說明" v-model.trim="line.purpose" required />
                </div>

                <div class="form-control small">
                  <label>類別</label>
                  <select v-model="line.category" @change="resetItemAndSize(line)" required>
                    <option value="" disabled>請選擇</option>
                    <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
                  </select>
                </div>

                <div class="form-control">
                  <label>品項</label>
                  <template v-if="line.category === '筆類'">
                    <select
                      v-model="line.item"
                      @change="resetSize(line)"
                      :disabled="!line.category"
                      required
                    >
                      <option value="" disabled>請選擇</option>
                      <option v-for="it in itemsByCategory['筆類']" :key="it" :value="it">{{ it }}</option>
                    </select>
                  </template>
                  <template v-else>
                    <input
                      type="text"
                      v-model.trim="line.item"
                      :disabled="!line.category"
                      required
                    />
                  </template>
                </div>

                <div class="form-control small">
                  <label>規格/尺寸</label>
                  <template v-if="sizeOptions(line).length">
                    <select
                      v-model="line.size"
                      :disabled="!line.item"
                      required
                    >
                      <option value="" disabled>請選擇</option>
                      <option v-for="s in sizeOptions(line)" :key="s" :value="s">{{ s }}</option>
                    </select>
                  </template>
                  <template v-else>
                    <input
                      type="text"
                      v-model.trim="line.size"
                      :disabled="!line.item"
                      required
                    />
                  </template>
                </div>

                <div class="form-control xsmall">
                  <label>數量</label>
                  <input v-model.number="line.qty" type="number" min="1" required />
                </div>
              </div>
              <div class="preview">
                <img :src="previewSrc(line)" alt="預覽" />
                <div class="cap">{{ line.item || '尚未選擇' }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="actions">
          <button type="button" class="btn-secondary" @click="addLine">＋ 新增一筆</button>
          <button type="button" class="btn-primary"   @click="submitAllStationery">送出全部</button>
        </div>
      </template>

      <!-- ---------------------- 針車零件 ---------------------- -->
      <template v-if="activeTab === 'sewing'">
        <div class="card-title-row">
          <h2 class="card-title">建立針車零件請購單</h2>
          <div class="title-actions">
            <button class="btn-outline" @click="() => stationFile?.click()">匯入 Excel</button>
            <input ref="stationFile" type="file" accept=".xlsx,.xls,.csv" class="hidden-file" />
          </div>
        </div>

        <div class="lines">
          <div v-for="(line, idx) in sewingLines" :key="line.id" class="line-row">
            <div class="line-head">
              <div class="title">表 #{{ idx + 1 }}</div>
              <div class="line-actions">
                <button type="button" class="btn-ghost" :disabled="sewingLines.length === 1" @click="removeSewingLine(idx)">刪除</button>
              </div>
            </div>

            <div class="line-body">
              <div class="line-fields">
                <div class="form-control small">
                  <label>領用日期</label>
                  <input type="date" v-model="line.date" required />
                </div>

                <div class="form-control">
                  <label>申請人</label>
                  <input type="text" placeholder="輸入姓名" v-model.trim="line.requester" required />
                </div>

                <div class="form-control">
                  <label>領用單位</label>
                  <select v-model="line.dept" required>
                    <option value="" disabled>請選擇</option>
                    <option v-for="d in departmentsSewing" :key="d" :value="d">{{ d }}</option>
                  </select>
                </div>

                <div class="form-control">
                  <label>用途/說明</label>
                  <input type="text" placeholder="請輸入用途說明" v-model.trim="line.purpose" required />
                </div>

                <div class="form-control small">
                  <label>類別</label>
                  <select v-model="line.category" @change="onSewingCategoryChange(line)" required>
                    <option value="" disabled>請選擇</option>
                    <option v-for="c in sewingCategories" :key="c" :value="c">{{ c }}</option>
                  </select>
                </div>

                <div class="form-control">
                  <label>品項</label>
                  <template v-if="line.category === '_1.大釜類'">
                    <select
                      v-model="line.item"
                      @change="onSewingItemChange(line)"
                      :disabled="!line.category"
                      required
                    >
                      <option value="" disabled>請選擇</option>
                      <option v-for="it in sewingItemsByCategory['_1.大釜類']" :key="it" :value="it">{{ it }}</option>
                    </select>
                  </template>
                  <template v-else>
                    <input
                      type="text"
                      v-model.trim="line.item"
                      :disabled="!line.category"
                      required
                    />
                  </template>
                </div>

                <div class="form-control small">
                  <label>規格/尺寸</label>
                  <template v-if="sewingSpecOptions(line).length">
                    <select
                      v-model="line.size"
                      :disabled="!line.item"
                      required
                    >
                      <option value="" disabled>請選擇</option>
                      <option v-for="s in sewingSpecOptions(line)" :key="s" :value="s">{{ s }}</option>
                    </select>
                  </template>
                  <template v-else>
                    <input
                      type="text"
                      v-model.trim="line.size"
                      :disabled="!line.item"
                      required
                    />
                  </template>
                </div>

                <div class="form-control xsmall">
                  <label>數量</label>
                  <input v-model.number="line.qty" type="number" min="1" required />
                </div>
              </div>

              <div class="preview">
                <img :src="SEWING_PLACEHOLDER" alt="預覽" />
                <div class="cap">{{ line.item || '尚未填寫' }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="actions">
          <button type="button" class="btn-secondary" @click="addSewingLine">＋ 新增一筆</button>
          <button type="button" class="btn-primary"   @click="submitSewing">送出申請</button>
        </div>
      </template>

      <!-- ---------------------- 防護具 ---------------------- -->
      <template v-if="activeTab === 'ppe'">
        <div class="card-title-row">
          <h2 class="card-title">建立防護具請購單</h2>
          <div class="title-actions">
            <button class="btn-outline" @click="() => stationFile?.click()">匯入 Excel</button>
            <input ref="stationFile" type="file" accept=".xlsx,.xls,.csv" class="hidden-file" />
          </div>
        </div>

        <div class="lines">
          <div v-for="(line, idx) in ppeLines" :key="line.id" class="line-row">
            <div class="line-head">
              <div class="title">表 #{{ idx + 1 }}</div>
              <div class="line-actions">
                <button type="button" class="btn-ghost" :disabled="ppeLines.length===1" @click="removePpeLine(idx)">刪除</button>
              </div>
            </div>

            <div class="line-body">
              <div class="line-fields">
                <div class="form-control">
                  <label>領取日期</label>
                  <input type="date" v-model="line.date" required />
                </div>

                <div class="form-control">
                  <label>領取人名稱</label>
                  <input type="text" v-model.trim="line.receiver" placeholder="輸入姓名" required />
                </div>

                <div class="form-control">
                  <label>單位</label>
                  <select v-model="line.dept" required>
                    <option value="" disabled>請選擇</option>
                    <option v-for="d in departmentsPPE" :key="d" :value="d">{{ d }}</option>
                  </select>
                </div>

                <div class="form-control">
                  <label>用途</label>
                  <input type="text" v-model.trim="line.purpose" placeholder="請輸入用途說明" required />
                </div>

                <div class="form-control">
                  <label>類別</label>
                  <select v-model="line.category" @change="onPpeCategoryChange(line)" required>
                    <option value="" disabled>請選擇</option>
                    <option v-for="c in ppeCategories" :key="c" :value="c">{{ c }}</option>
                  </select>
                </div>

                <div class="form-control">
                  <label>品項</label>
                  <select
                    v-model="line.item"
                    @change="onPpeItemChange(line)"
                    :disabled="!line.category"
                    required
                  >
                    <option value="" disabled>請選擇</option>
                    <option v-for="it in (ppeItemsByCategory[line.category] ?? [])" :key="it" :value="it">
                      {{ it }}
                    </option>
                  </select>
                </div>

                <div class="form-control small">
                  <label>規格/尺寸</label>
                  <template v-if="(ppeSizesByItem[line.item] ?? []).length">
                    <select
                      v-model="line.size"
                      :disabled="!line.item"
                      required
                    >
                      <option value="" disabled>請選擇</option>
                      <option v-for="s in ppeSizesByItem[line.item]" :key="s" :value="s">{{ s }}</option>
                    </select>
                  </template>
                  <template v-else>
                    <select
                      v-model="line.size"
                      :disabled="!line.item"
                      required
                    >
                      <option value="單一尺寸">單一尺寸</option>
                    </select>
                  </template>
                </div>

                <div class="form-control xsmall">
                  <label>數量</label>
                  <input type="number" min="1" v-model.number="line.qty" required />
                </div>
              </div>

              <div class="preview">
                <div class="cap">{{ line.item || '尚未選擇' }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="actions">
          <button type="button" class="btn-secondary" @click="addPpeLine">＋ 新增一筆</button>
          <button type="button" class="btn-primary"  @click="submitPpe">送出申請</button>
        </div>
      </template>
    </section>
  </div>
</template>

<script setup lang="ts">
import StaffLayout from '@/Layouts/StaffLayout.vue'
defineOptions({ layout: StaffLayout })

import { reactive, ref, onMounted } from "vue";
import { router, usePage } from "@inertiajs/vue3";
import * as XLSX from "xlsx";
type Tab = 'stationery' | 'sewing' | 'ppe';
const props = defineProps<{ presetTab?: Tab }>();

const page = usePage();
const getQuery = () => {
  const q = page.url.split('?')[1] || '';
  return new URLSearchParams(q);
};
const getTabFromUrl = (): Tab | null => {
  const t = getQuery().get('tab') as Tab | null;
  return (t && ['stationery','sewing','ppe'].includes(t)) ? t : null;
};

const activeTab = ref<Tab>('stationery');
onMounted(() => {
  activeTab.value = props.presetTab ?? getTabFromUrl() ?? 'stationery';
});

function switchTab(tab: Tab) {
  activeTab.value = tab;
  const base = page.url.split('?')[0];          
  const next = `${base}?tab=${tab}`;
  router.visit(next, {
    preserveScroll: true,
    preserveState: true,
    replace: true,
  });
}
const todayLocal = () => {
  const d = new Date();
  d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
  return d.toISOString().slice(0, 10);
};

/* ============ 文具 ============ */
type Line = {
  id: string;
  date: string;
  requester: string;
  dept: string;
  purpose: string;
  category: string;
  item: string;
  size: string;
  qty: number;
};

const uid = () =>
  (globalThis.crypto as any)?.randomUUID?.() ?? String(Date.now() + Math.random());

const newLine = (): Line => ({
  id: uid(),
  date: todayLocal(),
  requester: "",
  dept: "",
  purpose: "",
  category: "",
  item: "",
  size: "",
  qty: 1,
});

const lines = reactive<Line[]>([newLine()]);
function addLine()               { lines.push(newLine()); }
function removeLine(i: number)   { if (lines.length > 1) lines.splice(i, 1); }
function resetItemAndSize(line: Line) { line.item = ""; line.size = ""; }
function resetSize(line: Line)        { line.size = ""; }

const departmentsStationery = [
  "HQ 總務課","HQ 環保課","HQ 餐務課","HQ 安全室","化工","製工","HR",
  "HQ 材料開發","HQ 材料開發一","HQ 材料開發二","HQ 材料開發三","HQ 材料開發四","HQ 材料開發五",
  "HQ 量產採購","HQ 量產採購一","HQ 量產採購二","HQ 量產採購三","機械採購","機械採購一","貿易",
  "HQ貿易一","HQ貿易二","HQM-1","HQM-2","HQ 模具製造課一","HQ 模具製造課二","HQ 模具製造課三",
  "HQIN-1","HQIN-2","HQ 射出製造課","RDC","RDC-1","RDC-2","數位3D","CPU","CPU 1 課","CPU 2 課",
  "底部","整理課","RB一課","RB二課","EVA/PU 一課","EVA/PU 二課","保全課","LAB 課",
  "BB-1營業","BB-1-1業務","BB-1-2業務","BB-1-1 樣品室","BB-1-2 樣品室",
  "BB-2營業","BB-2-1業務","BB-2-2業務","BB-2-1 樣品室","BB-2-2 樣品室",
  "Kids-1營業","Kids-1-1業務","Kids-1-1 樣品室","Kids-2營業","Kids-2-1業務","Kids-2-1 樣品室",
  "Jordan-1營業","Jordan-1-1業務","Jordan-1-2業務","Jordan-1-1 樣品室","Jordan-1-2 樣品室",
  "Jordan-2營業","Jordan-2-1業務","Jordan-2-2業務","Jordan-2-1 樣品室","Jordan-2-2 樣品室",
  "Jordan-3營業","Jordan-3-1業務","Jordan-3-1 樣品室","SW-1營業","SW-1-1業務","SW-1-1 樣品室",
  "SW-2營業","SW-2-1業務","SW-2-1 樣品室","C&G-1 營業","C&G-1-1 業務","C&G-1-2 業務",
  "C&G-1-1 樣品室","C&G-1-2 樣品室","C&G-2 營業","C&G-2-1 業務","C&G-2-1 樣品室",
  "Training/NBY 營業","Training 業務","Training 樣品室","NBY 業務","NBY 樣品室",
  "FT總務課","E Sport-2樣品室","PD總務課","PD安全室","Salomon-1樣品室","Salomon-2樣品室",
  "HQ&FT 安全衛生課","料號管理",
];

const categories = ["筆類", "紙類", "標籤類", "工具類", "墨水_碳粉匣類", "其他類", "表單類"];

const itemsByCategory: Record<string, string[]> = {
  筆類: [
    "_1_原子筆","_2_奇異筆","_3_白板筆","_4_可更換卡水白板筆","_5_白板筆卡水","_6_油漆筆","_7_鉛筆",
    "_8_螢光筆","_9_秘書原子筆蕊","_10_摩擦筆蕊","_10_摩擦筆","_11_鉛筆蕊","_12_蠟筆",
    "_13_毛筆","_14_圭毛筆","_15_銀筆","_16_水解筆_欣欣","_16_水解筆_唐德_A13","_17_水彩筆",
    "_18_油畫筆","_19_細簽字筆","_20_單頭細字筆_油性_NO.600","_21_單頭超細細字筆_NO.800","_21_環保記號筆",
    "_22_水性銀筆","_23_水性銀筆心","_24_鋼珠筆_0.7mm_UM170","_45_奇異筆補充液","_46_白板筆補充液","_78_切割機鋼珠筆",
  ],
};

const sizesByItem: Record<string, string[]> = {
  "_1_原子筆": ["紅","藍","黑"],
  "_2_奇異筆": ["紅","藍","黑"],
  "_3_白板筆": ["紅","藍","黑"],
  "_4_可更換卡水白板筆": ["紅","藍","黑"],
  "_5_白板筆卡水": ["紅","藍","黑"],
  "_6_油漆筆": ["白","紅","黑","黃"],
  "_7_鉛筆": ["2B","6B","HB"],
  "_8_螢光筆": ["綠","藍","紅","黃","橘"],
  "_9_秘書原子筆蕊": ["藍"],
  "_10_摩擦筆蕊": ["藍","紅"],
  "_10_摩擦筆": ["Frixion Ball 0.7"],
  "_11_鉛筆蕊": ["2B","HB"],
  "_12_蠟筆": ["紅","藍","綠","白","黃"],
  "_13_毛筆": ["小楷"],
  "_14_圭毛筆": ["小狼圭天成16#","馬可威AR2000","AR290"],
  "_15_銀筆": ["油性"],
  "_16_水解筆_欣欣": ["粉紅","白","藍"],
  "_16_水解筆_唐德_A13": ["粉紅/塑膠筆頭","粉紅/壓克力筆頭"],
  "_17_水彩筆": ["#6","#8","#12","#20"],
  "_18_油畫筆": ["#5","#7","#8","#9","#10","#12","#16","#18"],
  "_19_細簽字筆": ["V5-黑","V5-紅"],
  "_20_單頭細字筆_油性_NO.600": ["紅","藍","黑"],
  "_21_單頭超細細字筆_NO.800": ["黑"],
  "_21_環保記號筆": ["-"],
  "_22_水性銀筆": ["白"],
  "_23_水性銀筆心": ["-"],
  "_24_鋼珠筆_0.7mm_UM170": ["紅","橘"],
  "_45_奇異筆補充液": ["紅","藍","黑"],
  "_46_白板筆補充液": ["紅","藍","黑"],
  "_78_切割機鋼珠筆": ["CS-3910201","KB700-BK"],
};

const ITEM_IMAGES: Record<string, string> = {
  "_1_原子筆": new URL("@/assets/items/_1_原子筆.jpg", import.meta.url).href,
  "_2_奇異筆": new URL("@/assets/items/_2_奇異筆.jpg", import.meta.url).href,
  "_3_白板筆": new URL("@/assets/items/_3_白板筆.png", import.meta.url).href,
};
const PLACEHOLDER = new URL("@/assets/items/placeholder.png", import.meta.url).href;

function sizeOptions(line: Line) { return sizesByItem[line.item] ?? []; }
function previewSrc(line: Line)  { return ITEM_IMAGES[line.item] ?? PLACEHOLDER; }

function submitAllStationery() {
  const invalid = lines.some(
    (l) =>
      !l.date || !l.requester || !l.dept || !l.purpose ||
      !l.category || !l.item || !l.size || !l.qty
  );
  if (invalid) {
    alert("文具：每一筆都要完整填寫（日期 / 領用人 / 單位 / 用途 / 類別 / 名稱 / 尺寸 / 數量）！");
    return;
  }
  const payload = {
    type: "stationery",
    submittedAt: new Date().toISOString(),
    lines: lines.map((l) => ({ ...l })),
  };
  console.table(payload.lines);
  alert("文具申請已送出");
  lines.splice(0, lines.length, newLine());
}

/* ============ 針車零件 ============ */
type SewingLine = Line;

const newSewingLine = (): SewingLine => ({
  id: uid(),
  date: todayLocal(),
  requester: "",
  dept: "",
  purpose: "",
  category: "",
  item: "",
  size: "",
  qty: 1,
});

const sewingLines = reactive<SewingLine[]>([newSewingLine()]);
function addSewingLine()             { sewingLines.push(newSewingLine()); }
function removeSewingLine(i: number) { if (sewingLines.length > 1) sewingLines.splice(i, 1); }

const departmentsSewing = [
  "RDC-1 課","CPU 1 課","CPU 2 課","保全課",
  "BB-1-1 樣品室","BB-1-2 樣品室","BB-2-1 樣品室","BB-2-2 樣品室",
  "Kids-1-1 樣品室","Kids-2-1 樣品室",
  "Jordan-1-1 樣品室","Jordan-1-2 樣品室","Jordan-2-1 樣品室","Jordan-2-2 樣品室","Jordan-3-1 樣品室",
  "SW-1-1 樣品室","SW-2-1 樣品室",
  "C&G-1-1 樣品室","C&G-1-2 樣品室","C&G-2-1 樣品室",
  "Training 樣品室","NBY 樣品室",
  "E Sport-2 樣品室","Bag 樣品室","Nsoccer 樣品室","Crocs 樣品室","E Sport-1 樣品室",
  "底廠","Salomon-1樣品室","Salomon-2樣品室",
];

const sewingCategories = [
  "_1.大釜類","_2.梭殼_梭子類","_3.針版類","_4.九齒類","_5.布押類","_6.牛角類",
  "_7.螺絲類","_8.切刀類","_9.輪錢類","_10.調壓器類","_11.天祥_針柱類","_12.齒輪類",
  "_13.其他類","_14.車針類",
];

const sewingItemsByCategory: Record<string, string[]> = {
  "_1.大釜類": [
    "_1_1單針大釜","_1_2大釜","_1_3大釜","_1_4大釜","_1_5大釜","_1_6大釜","_1_7高頭車大釜","_1_8高頭車大釜",
  ],
};

const sewingSpecsByItem: Record<string, string[]> = {
  "_1_1單針大釜": ["HSH 7.94BTR" , "單針平車 189"],
  "_1_2大釜":     ["JUKI 1246 HPF_490(6)TR_CP6梭床" , "高頭單針螺拉車自動切線"],
  "_1_3大釜":     ["PFAFF91_119386_91 " , " 高頭單針螺拉車_491"],
  "_1_4大釜":     ["JUKI 1290 " , " 萬諾車_JUKI_1290"],
  "_1_5大釜":     ["50210140010 " , " 四頭刺繡機_TAJIMA"],
  "_1_6大釜":     ["651 " , " 萬諾車_651_兄弟牌"],
  "_1_7高頭車大釜": ["380B " , " 高頭滾邊車"],
  "_1_8高頭車大釜": ["AB6100_0A " , " 高頭雙針螺拉車CS_6112BT"],
};

const SEWING_PLACEHOLDER = PLACEHOLDER;

function onSewingCategoryChange(line: SewingLine) {
  line.item = "";
  line.size = "";
}
function onSewingItemChange(line: SewingLine) {
  const opts = sewingSpecsByItem[line.item] ?? [];
  line.size = opts[0] ?? "";
}
function sewingSpecOptions(line: SewingLine) {
  return sewingSpecsByItem[line.item] ?? [];
}

function submitSewing() {
  const invalid = sewingLines.some(
    (l) => !l.date || !l.requester || !l.dept || !l.purpose || !l.category || !l.item || !l.size || !l.qty
  );
  if (invalid) {
    alert("針車零件：每一筆都要完整填寫（日期 / 申請人 / 單位 / 用途 / 類別 / 名稱 / 規格 / 數量）！");
    return;
  }

  const payload = {
    type: "sewing",
    submittedAt: new Date().toISOString(),
    lines: sewingLines.map((l) => ({ ...l })),
  };
  console.table(payload.lines);
  alert("針車零件申請已送出");
  sewingLines.splice(0, sewingLines.length, newSewingLine());
}

/* ============ 防護具 ============ */
type PpeLine = {
  id: number;
  date: string;      
  receiver: string;
  dept: string;
  purpose: string;
  category: string;
  item: string;
  size: string;
  qty: number;
  photoUrl?: string;
};

const departmentsPPE = [
  "營建","PC&Network-1","PC&Network-2","MIS","PIS","資安","環保課","HQ 安全室一","HQ 安全室二","HQ 安全室三","HQ 安全室四","HQ 安全室五","HQ 總務課","HQ 餐務課","HQ 材料開發一","HQ 材料開發二","HQ 材料開發三","HQ 材料開發四","HQ 材料開發五","HQ 量產採購一","HQ 量產採購二","HQ 量產採購三","機械採購一","HQ 貿易一","HQ 貿易二","RDC-1","RDC-1 課","RDC-2","TPM","報價","底部","CPU1 課","CPU2 課","整理課","RB 一課","RB 二課","EVA/PU 一課","EVA/PU 二課","HQ 保全課","BB-1-1 業務","BB-1-1 樣品室","BB-1-2 業務","BB-1-2 樣品室","BB-2-1 業務","BB-2-1 樣品室","BB-2-2 業務","BB-2-2 樣品室","Kids-1-1 業務","Kids-1-1 樣品室","Kids-1-2 業務","Kids-1-2 樣品室","Kids-2-1 業務","Kids-2-1 樣品室","Kids-2-2 業務","Kids-2-2 樣品室","C&G-1-1業務","C&G-1-1樣品室","C&G-1-2業務","C&G-1-2樣品室","C&G-2-1業務","C&G-2-1樣品室","SW-1-1業務","SW-1-1 樣品室","SW-2-1 業務","SW-2-1 樣品室","Jordan-1 營業處","Jordan-1-1 業務","Jordan-1-1 樣品室","Jordan-1-2 業務","Jordan-1-2 樣品室","Jordan-2-1 業務","Jordan-2-1 樣品室","Jordan-2-2 業務","Jordan-2-2 樣品室","Jordan-1-3 業務","Jordan-1-3 樣品室","Training 業務","Training 樣品室","NBY業務","NBY樣品室","HQM-1","HQM-2","HQ 模具製造一課","HQ 模具製造二課","HQ 模具製造三課","HQIN-1","HQIN-2","HQ 射出製造課","吳明書總工程師","洪啓源總工程師","蔡政達總工程師","製工-1","製工-2","技術 - 化工","LAB課","FT 總務課","FT 安全室","FT 採購","機械採購二","FT/PD貿易","AS業務","AS 技術","周志峰總工程師","AUTO R&D","劉學棟總工程師","李倫碩總工程師","林佳弘總工程師","曾俊諺總工程師","設備開發-1","設備開發-2","設備組裝","設備服務","E Sport-2-1 業務","E Sport-2-2 業務","E Sport-2 樣品室","Nsoccer 樣品室","Nsoccer 業務","Bag 樣品室","Bag 業務","PD 總務課","PD 安全室","PD 材料開發一","PD 材料開發二","PD 量產採購","PD 模具製造一課","PD 模具製造二課","PD 模具製造三課","PDIN","PD 射出製造一課","PD 射出製造二課","Crocs-1 業務","Crocs-1 樣品室","Crocs-2 業務","Crocs 生產計劃","Crocs 技術","底廠","底廠 A 課","底廠 B 課","底廠 C 課","營業部長二 - 化工","蘇晋德總工程師","葉建良總工程師","周建新總工程師","劉景隆總工程師","楊宗霖總工程師","E Sport-1-1 業務","E Sport-1-2 業務","E Sport-1-3 業務","E Sport-1 樣品室","Gball 業務","Salomon-1-1 業務","Salomon-1-2 業務","Salomon-1 樣品室","Salomon-2-1 業務","Salomon-2-2 業務","Salomon-2 樣品室","FR 總務課","FR 安全室","FL 總務課","FL 儲運課","教保課","教務課","幼兒園總務課",
];

const ppeCategories = ["頭部防護具","面部防護具","耳部防護具","身部防護具","手部防護具","足部防護具","其他防護具"];

const ppeItemsByCategory: Record<string, string[]> = {
  頭部防護具: [
    "安全帽 藍鷹牌 (ABS) 旋鈕式 (黃)",
    "安全帽 3M 牌透氣式 H700",
    "配件：帽帶 配合插孔式/旋鈕式黃使用",
    "A-3 鋁框 配合插孔式/旋鈕式黃使用",
    "塑膠內襯 插孔式 M-2",
    "塑膠內襯 旋鈕式 M-22R",
    "塑膠內襯 旋鈕式 3M 牌",
    "防火頭盔 (耐 1,650℃) X20-VB",
    "配件：防熱鍍金膜片 X20-VB 專用",
    "防熱頭盔 (耐 1,093℃) LAKELAND 510",
    "配件：前置面罩 LAKELAND 510 專用 (MOQ5)",
    "配件：防熱鍍金膜片 LAKELAND 510 專用 (MOQ5)",
    "防火頭罩 藍鷹牌 AL-1",
    "配件：鍍鋁片 (外) 藍鷹牌 AL-1",
    "配件：玻璃片 (中) 藍鷹牌 AL-1",
    "配件：PC 片 (內) 藍鷹牌 AL-1",
    "簡易式頭盔 B1 黃色",
    "無塵室 - 頭盔 A5730",
    "無塵室 - 頭帶 搭配 WF5605A 白色夾層鬆緊帶",
    "無塵帽 A6006",
  ],
};

const ppeSizesByItem: Record<string, string[]> = {};
for (const it of ppeItemsByCategory["頭部防護具"]) {
  ppeSizesByItem[it] = it.startsWith("安全帽") ? ["可調整", "M", "L"] : ["單一尺寸"];
}

const PPE_PLACEHOLDER = new URL("@/assets/items/placeholder.png", import.meta.url).href;


let ppeId = 1;
const ppeLines = reactive<PpeLine[]>([
  { id: ppeId++, date: todayLocal(), receiver: "", dept: "", purpose: "", category: "", item: "", size: "", qty: 1, photoUrl: "" },
]);

function addPpeLine()               { ppeLines.push({ id: ppeId++, date: todayLocal(), receiver: "", dept: "", purpose: "", category: "", item: "", size: "", qty: 1, photoUrl: "" }); }
function removePpeLine(idx: number) { if (ppeLines.length > 1) ppeLines.splice(idx, 1); }
function onPpeCategoryChange(line: PpeLine) { line.item = ""; line.size = ""; }
function onPpeItemChange(line: PpeLine)      { line.size = ppeSizesByItem[line.item]?.[0] ?? "單一尺寸"; }

function submitPpe() {
  for (let i = 0; i < ppeLines.length; i++) {
    const l = ppeLines[i];
    if (!l.date || !l.receiver || !l.dept || !l.purpose || !l.category || !l.item || !l.size || !l.qty) {
      alert(`防護具：第 ${i + 1} 筆尚未填寫完整！`);
      return;
    }
  }
  const payload = { type: "ppe", submittedAt: new Date().toISOString(), lines: ppeLines.map(l => ({ ...l })) };
  console.table(payload.lines);
  alert("防護具申請已送出");
  ppeLines.splice(0, ppeLines.length, { id: ppeId++, date: todayLocal(), receiver: "", dept: "", purpose: "", category: "", item: "", size: "", qty: 1, photoUrl: "" });
}

const stationFile = ref<HTMLInputElement | null>(null);
</script>



<style scoped>
.req-wrap {
  max-width: 1200px;
  margin: 20px auto;
  display: grid;
  grid-template-columns: 220px 1fr;
  gap: 20px;
}

.sidebar {
  display: flex;
  flex-direction: column;
  gap: 25px;
}
.side-btn {
  border: none;
  padding: 18px; 
  border-radius: 12px;
  font-weight: 800;
  font-size: 18px; 
  background: linear-gradient(135deg, #f0f4f7, #e8f0ee);
  cursor: pointer;
  transition: all .2s ease;
  text-align: center;
  box-shadow: 0 4px 12px rgba(0,0,0,.08);
}
.side-btn:hover {
  background: linear-gradient(135deg, #dff2e8, #d4ede2);
  transform: translateY(-2px);
}
.side-btn.active {
  background: linear-gradient(135deg, #2d8659, #1f6a45);
  color: #fff;
}
.card {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 14px 30px rgba(0,0,0,.08);
  padding: 26px 26px 30px; 
}

.card-title {
  margin: 0 0 12px;
  font-size: 26px; 
  font-weight: 900;
  letter-spacing: .2px;
}

.card-title-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin: 0 0 12px;
}

.title-actions {
  display: flex;
  gap: 12px;
}
.lines {
  display: flex;
  flex-direction: column;
  gap: 18px; 
}

.line-row {
  border: 1px dashed #e3ece8;
  border-radius: 12px;
  background: #fafdfc;
  padding: 14px; 
}

.line-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px; 
}

.line-head .title {
  font-weight: 900;
  font-size: 18px; 
}

.line-actions {
  display: flex;
  gap: 10px; 
}


.line-body {
  display: grid;
  grid-template-columns: 1fr 180px; 
  gap: 16px; 
}

.line-fields {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); 
  gap: 18px; 
}

.form-control {
  display: flex;
  flex-direction: column;
}

.form-control label {
  font-weight: 800;
  margin-bottom: 8px; 
  font-size: 16px; 
  color: #0f172a;
}

.form-control input,
.form-control select {
  height: 52px; 
  padding: 0 16px; 
  border-radius: 10px;
  border: 1px solid #d5dde0;
  outline: none;
  font-size: 16px; 
  transition: box-shadow .15s ease, border-color .15s ease, background .15s ease;
  background: #fff;
}
.form-control input:focus,
.form-control select:focus {
  border-color: #2d8659;
  box-shadow: 0 0 0 3px rgba(45,134,89,.25);
  background: #fcfffd;
}
.form-control.small { max-width: 240px; }  
.form-control.xsmall { max-width: 140px; }  
.preview {
  border-radius: 10px;
  border: 1px solid #e2e8f0;
  background: #fff;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}
.preview img {
  width: 100%;
  height: 120px; 
  object-fit: contain;
}

.preview .cap {
  font-size: 16px;
  color: #475569;
  padding: 8px 0; 
  text-align: center;
}
.actions {
  display: flex;
  gap: 14px;         
  margin-top: 16px;   
  justify-content: flex-end;
}
.btn-primary {
  background: linear-gradient(135deg, #2d8659, #1f6a45);
  color: #fff;
  border: none;
  border-radius: 999px;
  padding: 14px 24px; 
  font-size: 16px;   
  font-weight: 800;
  cursor: pointer;
  box-shadow: 0 6px 16px rgba(0,0,0,.2);
  transition: filter .18s ease, transform .02s ease;
}
.btn-primary:hover { filter: brightness(1.08); }
.btn-primary:active { transform: translateY(1px); }

.btn-secondary {
  border: 1px solid #cfe0db;
  background: #f7fbfa;
  border-radius: 999px;
  padding: 14px 20px; 
  text-decoration: none;
  color: #0f172a;
  font-weight: 800;
  font-size: 16px;   
  cursor: pointer;
  transition: background .15s ease, color .15s ease, border-color .15s ease;
}
.btn-secondary:hover {
  background: #eefaf4;
  border-color: #b8d6cd;
}
.btn-ghost {
  border: 1px solid #e2e8f0;
  background: #fff;
  border-radius: 10px;
  height: 46px; 
  cursor: pointer;
  font-weight: 800;
  font-size: 16px;
  padding: 0 14px; 
  transition: background .15s ease, color .15s ease, border-color .15s ease;
}
.btn-ghost:hover {
  background: #f8fafc;
  border-color: #d7dee7;
}
.btn-ghost:disabled {
  opacity: .45;
  cursor: not-allowed;
}
.btn-outline{
  padding: 10px 14px; 
  border-radius: 10px;
  border:5px solid #bfe8d7;              
  background: #fff; 
  font-weight: 800;
  font-size: 16px;
  cursor: pointer;
  transition: background .18s ease, color .18s ease, border-color .18s ease;
}
.btn-outline:hover{
  background: linear-gradient(135deg, #2d8659, #1f6a45);
  color:#fff;
  border-color: transparent;
}
.hidden-file { display: none; }
.empty {
  padding: 26px; 
  color: #64748b;
  background: #f8fafc;
  border: 1px dashed #e2e8f0;
  border-radius: 12px;
}
@media (max-width: 1024px) {
  .req-wrap {
    margin: 110px 16px;
    grid-template-columns: 200px 1fr;
  }
  .line-body {
    grid-template-columns: 1fr; 
  }
  .preview img { height: 140px; }
}

@media (max-width: 640px) {
  .req-wrap {
    margin: 96px 12px;
    grid-template-columns: 1fr;
    gap: 16px;
  }
  .sidebar {
    flex-direction: row;
    flex-wrap: wrap;
    gap: 10px;
  }
  .side-btn {
    flex: 1 1 30%;
    padding: 14px;
    font-size: 16px; 
  }
  .card-title { font-size: 24px; }
  .form-control input, .form-control select { height: 50px; font-size: 15px; }
  .btn-primary, .btn-secondary, .btn-ghost, .btn-outline { font-size: 15px; padding: 12px 18px; }
}
</style>
