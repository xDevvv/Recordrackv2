# Project-F Agent Instructions

## Active Project

Project-F

## Shared Instructions

Shared agent instructions are located at:

../AGENTS.md

Read and follow them when accessible.

## Project Knowledge

Knowledge directory:

../Knowledge/Project-F/

Knowledge entry point:

../Knowledge/Project-F/INDEX.md

## Shared Knowledge

../Knowledge/Shared/

Retrieve shared knowledge only when relevant.

## Context Retrieval

- Prefer Ripgrep for targeted searches.
- Retrieve only relevant project notes and source files.
- Do not load the entire knowledge vault.
- Do not inspect unrelated projects.
- Expand context only when necessary.
- Preserve correctness and testing quality.

## Session Continuity

When resuming previous work, retrieve:

../Knowledge/Project-F/03-Memory/Session-Handoff.md

Retrieve Current-State.md when project status is needed.

## Persistent Memory

Update relevant Project-F knowledge after substantial
changes or important discoveries.

Preserve verified decisions, solutions, and blockers.

## Project-Specific Requirements

Add project-specific coding conventions,
technical constraints, and testing requirements here.

## Benchmarking and memory

- For controlled benchmarks, follow [Benchmarking](../Knowledge/Shared/Benchmarking.md). Baseline skips persistent notes, including handoffs, while retaining applicable instructions and verification. Optimized runs retrieve selectively.
- Classify task scope and expand context as evidence requires under [Context Budget](../Knowledge/Shared/Context-Budget.md).
- Update affected notes after durable changes under [Knowledge Maintenance](../Knowledge/Shared/Knowledge-Maintenance.md). Protect secrets and verify claims against current sources.
