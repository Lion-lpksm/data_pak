'use client';

import { useState, useEffect, useCallback } from 'react';
import api from '@/lib/axios';
import {
  BarChart,
  Bar,
  XAxis,
  YAxis,
  CartesianGrid,
  Tooltip,
  ResponsiveContainer,
  Cell,
  LabelList,
} from 'recharts';
import { Loader2, Users, ChevronDown, ChevronUp, ExternalLink, ChevronRight } from 'lucide-react';
import Link from 'next/link';
import { toast } from 'sonner';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';

// ─── Types ────────────────────────────────────────────────────────────────────

interface WorkerEntry {
  id: number;
  nama: string;
  nik: string;
  perusahaan: string;
  jenis_kasus: string;
  status_detail: string;
  progress: number;
}

interface StepStat {
  key: string;
  label: string;
  jumlah: number;
  pekerja: WorkerEntry[];
}

// ─── Ordered step config: color + short X-axis label ─────────────────────────

const stepConfig: Record<string, {
  bar: string;
  light: string;
  text: string;
  border: string;
  shortLabel: string;  // shown on X-axis (compact)
}> = {
  'Faktor Fisika': {
    bar: '#f59e0b',        // amber
    light: 'bg-amber-50',
    text: 'text-amber-600',
    border: 'border-amber-200',
    shortLabel: 'Faktor\nFisika',
  },
  'Faktor Kimia': {
    bar: '#06b6d4',        // cyan
    light: 'bg-cyan-50',
    text: 'text-cyan-600',
    border: 'border-cyan-200',
    shortLabel: 'Faktor\nKimia',
  },
  'Faktor Biologi': {
    bar: '#3b82f6',        // blue
    light: 'bg-blue-50',
    text: 'text-blue-600',
    border: 'border-blue-200',
    shortLabel: 'Faktor\nBiologi',
  },
  'Faktor Ergonomi': {
    bar: '#8b5cf6',        // violet
    light: 'bg-violet-50',
    text: 'text-violet-600',
    border: 'border-violet-200',
    shortLabel: 'Faktor\nErgonomi',
  },
  'Faktor Psikososial': {
    bar: '#f43f5e',        // rose
    light: 'bg-rose-50',
    text: 'text-rose-600',
    border: 'border-rose-200',
    shortLabel: 'Faktor\nPsikososial',
  },
};

const caseTypeLabels: Record<string, string> = {
  PAK: 'PAK (Penyakit Kerja)',
  K3: 'K3 (Kecelakaan)',
  PHK: 'PHK (Kasus)',
};

// ─── X-axis tick with line breaks ─────────────────────────────────────────────

function CustomXAxisTick({ x, y, payload }: { x: number; y: number; payload: { value: string } }) {
  const cfg = stepConfig[payload.value];
  const lines = cfg?.shortLabel?.split('\n') ?? [payload.value];
  return (
    <g transform={`translate(${x},${y})`}>
      {lines.map((line: string, i: number) => (
        <text
          key={i}
          x={0}
          y={0}
          dy={14 + i * 14}
          textAnchor="middle"
          fill="#94a3b8"
          fontSize={10}
          fontWeight={700}
        >
          {line}
        </text>
      ))}
    </g>
  );
}

// ─── Custom Tooltip ───────────────────────────────────────────────────────────

function CustomTooltip({ active, payload }: { active?: boolean; payload?: any[] }) {
  if (active && payload && payload.length) {
    const d = payload[0].payload as StepStat;
    const cfg = stepConfig[d.key];
    return (
      <div className="bg-white border border-slate-200 rounded-xl shadow-lg p-3 min-w-[170px]">
        <p className={`text-[10px] font-bold uppercase tracking-wider ${cfg?.text} mb-1`}>
          {d.label}
        </p>
        <p className="text-2xl font-extrabold text-[#0f172a]">{d.jumlah}</p>
        <p className="text-[11px] text-slate-400 font-medium">pekerja terpajan</p>
      </div>
    );
  }
  return null;
}

function CustomTrendTooltip({ active, payload, label }: { active?: boolean; payload?: any[]; label?: string }) {
  if (active && payload && payload.length) {
    return (
      <div className="bg-white border border-slate-200 rounded-xl shadow-lg p-3 min-w-[190px]">
        <p className="text-[11px] font-bold text-slate-800 mb-2 border-b pb-1 border-slate-100">
          Periode: {label}
        </p>
        <div className="space-y-1.5">
          {payload.map((p) => (
            <div key={p.name} className="flex justify-between items-center gap-4 text-[11px]">
              <div className="flex items-center gap-1.5">
                <div className="w-2 h-2 rounded-full" style={{ backgroundColor: p.color }} />
                <span className="text-slate-500 font-medium">{p.name}</span>
              </div>
              <span className="font-bold text-slate-800">{p.value}</span>
            </div>
          ))}
        </div>
      </div>
    );
  }
  return null;
}

// ─── Worker Drill-down Row ────────────────────────────────────────────────────

function WorkerRow({ w }: { w: WorkerEntry }) {
  const content = (
    <div className="flex items-center gap-3 py-2.5 border-b border-white/60 last:border-b-0 group cursor-pointer hover:bg-slate-50/50 rounded-lg px-2 transition-all">
      <div className="h-8 w-8 rounded-full bg-white text-slate-600 flex items-center justify-center text-xs font-bold shrink-0 shadow-sm">
        {w.nama.charAt(0).toUpperCase()}
      </div>
      <div className="flex-1 min-w-0">
        <p className="text-[13px] font-bold text-[#1e293b] truncate">{w.nama}</p>
        <p className="text-[11px] text-[#94a3b8] truncate">{w.perusahaan}</p>
      </div>
      <div className="flex flex-col items-end shrink-0 gap-1">
        <span className="text-[10px] font-bold text-slate-400 uppercase">
          {caseTypeLabels[w.jenis_kasus] ?? w.jenis_kasus ?? '—'}
        </span>
        <div className="w-16 h-1.5 bg-white/60 rounded-full overflow-hidden">
          <div
            className="h-full bg-[#0ea5e9] rounded-full transition-all"
            style={{ width: `${w.progress}%` }}
          />
        </div>
      </div>
      <div className="opacity-0 group-hover:opacity-100 transition-opacity shrink-0">
        <ChevronRight className="h-4 w-4 text-[#0ea5e9]" />
      </div>
    </div>
  );

  if (w.id) {
    return (
      <Link href={`/pekerja/${w.id}`} className="block">
        {content}
      </Link>
    );
  }
  return content;
}

// ─── Main Component ───────────────────────────────────────────────────────────

export default function AdvokasiBarChart() {
  const [stats, setStats] = useState<StepStat[]>([]);
  const [total, setTotal] = useState(0);
  const [loading, setLoading] = useState(true);
  const [expandedKey, setExpandedKey] = useState<string | null>(null);
  const [caseTypeFilter, setCaseTypeFilter] = useState<string>('all');
  const [monthlyTrend, setMonthlyTrend] = useState<any[]>([]);
  const [yearlyTrend, setYearlyTrend] = useState<any[]>([]);
  const [viewMode, setViewMode] = useState<'overview' | 'monthly' | 'yearly'>('overview');

  const fetchStats = useCallback(async (withWorkers = false, currentCaseType = 'all') => {
    if (!withWorkers) setLoading(true);
    try {
      const params: any = { include_workers: withWorkers };
      if (currentCaseType !== 'all') {
        params.jenis_kasus = currentCaseType;
      }
      const res = await api.get('/advokasi/stats', { params });
      if (res.data.status === 'success') {
        setStats(res.data.data);
        setTotal(res.data.total);
        if (res.data.monthly_trend) setMonthlyTrend(res.data.monthly_trend);
        if (res.data.yearly_trend) setYearlyTrend(res.data.yearly_trend);
      }
    } catch (error) {
      console.error('Failed to fetch advocacy stats', error);
      toast.error('Gagal mengambil data advokasi.');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    fetchStats(false, caseTypeFilter); // Initial load without workers
  }, [fetchStats, caseTypeFilter]);

  const toggleStep = async (key: string) => {
    if (expandedKey === key) {
      setExpandedKey(null);
      return;
    }

    // If we don't have worker data for this step, fetch it
    const step = stats.find(s => s.key === key);
    if (step && step.jumlah > 0 && (!step.pekerja || step.pekerja.length === 0)) {
      toast.loading('Memuat daftar pekerja...', { id: 'fetch-workers' });
      await fetchStats(true, caseTypeFilter);
      toast.dismiss('fetch-workers');
    }
    
    setExpandedKey(key);
  };

  const expandedStep = stats.find((s) => s.key === expandedKey);

  return (
    <div className="flex flex-col">

      {/* ── Chart header ── */}
      <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-5">
        <div>
          <h2 className="text-[17px] font-bold text-[#0f172a]">Tren Hazard Pajanan</h2>
          <p className="text-sm text-[#64748b] mt-1">
            Distribusi jumlah pekerja berdasarkan 5 faktor hazard pajanan
          </p>
        </div>
        <div className="flex flex-wrap items-center gap-3 shrink-0 w-full md:w-auto">
          {/* Pill Tabs for View Mode */}
          <div className="flex bg-slate-100 p-0.5 rounded-xl border border-slate-200 shadow-inner">
            <button
              onClick={() => setViewMode('overview')}
              className={`px-3.5 py-1.5 rounded-lg text-[11px] font-bold transition-all duration-200 ${
                viewMode === 'overview'
                  ? 'bg-white text-slate-800 shadow-sm border border-slate-200/50'
                  : 'text-slate-500 hover:text-slate-800'
              }`}
            >
              Faktor Pajanan
            </button>
            <button
              onClick={() => setViewMode('monthly')}
              className={`px-3.5 py-1.5 rounded-lg text-[11px] font-bold transition-all duration-200 ${
                viewMode === 'monthly'
                  ? 'bg-white text-slate-800 shadow-sm border border-slate-200/50'
                  : 'text-slate-500 hover:text-slate-800'
              }`}
            >
              Bulanan
            </button>
            <button
              onClick={() => setViewMode('yearly')}
              className={`px-3.5 py-1.5 rounded-lg text-[11px] font-bold transition-all duration-200 ${
                viewMode === 'yearly'
                  ? 'bg-white text-slate-800 shadow-sm border border-slate-200/50'
                  : 'text-slate-500 hover:text-slate-800'
              }`}
            >
              Tahunan
            </button>
          </div>

          <Select value={caseTypeFilter} onValueChange={v => setCaseTypeFilter(v || 'all')}>
            <SelectTrigger className="h-9 text-xs font-bold bg-white w-[130px] rounded-xl border-slate-200 focus:ring-0 focus:ring-offset-0">
              <SelectValue placeholder="Pilih Kategori" />
            </SelectTrigger>
            <SelectContent className="rounded-xl">
              <SelectItem value="all">Semua Kasus</SelectItem>
              <SelectItem value="PAK">PAK</SelectItem>
              <SelectItem value="K3">K3</SelectItem>
              <SelectItem value="PHK">PHK</SelectItem>
            </SelectContent>
          </Select>
          <div className="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-100 shadow-sm shrink-0">
            <div className="w-2 h-2 rounded-full bg-[#0ea5e9] animate-pulse" />
            <span className="text-[11px] font-bold text-[#64748b]">
              {loading ? '—' : `${total} Pekerja Aktif`}
            </span>
          </div>
        </div>
      </div>

      {/* ── Chart ── */}
      {loading ? (
        <div className="flex items-center justify-center min-h-[220px]">
          <div className="flex flex-col items-center gap-3">
            <Loader2 className="h-7 w-7 text-[#0ea5e9] animate-spin" />
            <p className="text-xs text-slate-400 font-medium">Memuat data advokasi...</p>
          </div>
        </div>
      ) : viewMode === 'overview' ? (
        <ResponsiveContainer width="100%" height={240}>
          <BarChart
            data={stats}
            margin={{ top: 22, right: 8, left: -22, bottom: 36 }}
            barCategoryGap="28%"
          >
            <CartesianGrid strokeDasharray="3 3" stroke="#f1f5f9" vertical={false} />
            <XAxis
              dataKey="key"
              tick={<CustomXAxisTick {...({} as any)} />}
              axisLine={false}
              tickLine={false}
              interval={0}
            />
            <YAxis
              tick={{ fontSize: 11, fill: '#cbd5e1' }}
              axisLine={false}
              tickLine={false}
              allowDecimals={false}
            />
            <Tooltip content={<CustomTooltip />} cursor={{ fill: '#f8fafc' }} />
            <Bar
              dataKey="jumlah"
              radius={[8, 8, 0, 0]}
              maxBarSize={54}
              onClick={(data) => toggleStep(data.key)}
              style={{ cursor: 'pointer' }}
            >
              <LabelList
                dataKey="jumlah"
                position="top"
                style={{ fontSize: 12, fontWeight: 800, fill: '#475569' }}
              />
              {stats.map((entry) => (
                <Cell
                  key={entry.key}
                  fill={stepConfig[entry.key]?.bar ?? '#0ea5e9'}
                  opacity={expandedKey && expandedKey !== entry.key ? 0.3 : 1}
                />
              ))}
            </Bar>
          </BarChart>
        </ResponsiveContainer>
      ) : (
        <ResponsiveContainer width="100%" height={240}>
          <BarChart
            data={viewMode === 'monthly' ? monthlyTrend : yearlyTrend}
            margin={{ top: 22, right: 8, left: -22, bottom: 10 }}
          >
            <CartesianGrid strokeDasharray="3 3" stroke="#f1f5f9" vertical={false} />
            <XAxis
              dataKey="period"
              axisLine={false}
              tickLine={false}
              tick={{ fill: '#94a3b8', fontSize: 10, fontWeight: 700 }}
            />
            <YAxis
              tick={{ fontSize: 11, fill: '#cbd5e1' }}
              axisLine={false}
              tickLine={false}
              allowDecimals={false}
            />
            <Tooltip content={<CustomTrendTooltip />} cursor={{ fill: '#f8fafc' }} />
            <Bar dataKey="Faktor Fisika" stackId="a" fill="#f59e0b" name="Faktor Fisika" />
            <Bar dataKey="Faktor Kimia" stackId="a" fill="#06b6d4" name="Faktor Kimia" />
            <Bar dataKey="Faktor Biologi" stackId="a" fill="#3b82f6" name="Faktor Biologi" />
            <Bar dataKey="Faktor Ergonomi" stackId="a" fill="#8b5cf6" name="Faktor Ergonomi" />
            <Bar dataKey="Faktor Psikososial" stackId="a" fill="#f43f5e" name="Faktor Psikososial" radius={[4, 4, 0, 0]} />
          </BarChart>
        </ResponsiveContainer>
      )}

      {/* ── Step legend chips (clickable) ── */}
      {!loading && (
        <div className="flex flex-wrap gap-2 mt-1 mb-3">
          {stats.map((s) => {
            const cfg = stepConfig[s.key];
            const isActive = expandedKey === s.key;
            return (
              <button
                key={s.key}
                onClick={() => toggleStep(s.key)}
                className={`
                  flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold
                  border transition-all duration-200
                  ${isActive
                    ? `${cfg.light} ${cfg.text} ${cfg.border} shadow-sm`
                    : 'bg-slate-50 text-slate-400 border-slate-100 hover:border-slate-200 hover:text-slate-600'
                  }
                `}
              >
                <div
                  className="w-2 h-2 rounded-full"
                  style={{ backgroundColor: cfg?.bar }}
                />
                {s.label}
                <span
                  className={`
                    inline-flex items-center justify-center min-w-[18px] h-[18px]
                    rounded-full text-[9px] font-extrabold px-1
                    ${isActive ? 'bg-white/70' : 'bg-slate-100'}
                  `}
                >
                  {s.jumlah}
                </span>
                {isActive
                  ? <ChevronUp className="h-3 w-3" />
                  : <ChevronDown className="h-3 w-3" />
                }
              </button>
            );
          })}
        </div>
      )}

      {/* ── Drill-down: Worker list per step ── */}
      {expandedKey && expandedStep && (() => {
        const cfg = stepConfig[expandedKey];
        return (
          <div className={`rounded-[14px] border ${cfg.border} ${cfg.light} p-4`}>
            {/* Panel header */}
            <div className="flex items-center justify-between mb-3">
              <div className="flex items-center gap-2">
                <Users className={`h-4 w-4 ${cfg.text}`} />
                <span className={`text-[12px] font-bold ${cfg.text} uppercase tracking-wider`}>
                  {expandedStep.label} — {expandedStep.jumlah} Pekerja Terpajan
                </span>
              </div>
              <Link
                href="/advokasi"
                className={`text-[11px] font-bold ${cfg.text} hover:underline flex items-center gap-1`}
              >
                Lihat di Advokasi <ExternalLink className="h-3 w-3" />
              </Link>
            </div>

            {/* Worker rows */}
            {expandedStep.pekerja.length === 0 ? (
              <p className="text-xs text-slate-400 italic py-3 text-center">
                Belum ada pekerja yang terpajan hazard ini.
              </p>
            ) : (
              <div className="max-h-[500px] overflow-y-auto pr-1">
                {expandedStep.pekerja.map((w, i) => (
                  <WorkerRow key={w.id ?? i} w={w} />
                ))}
              </div>
            )}
          </div>
        );
      })()}
    </div>
  );
}
